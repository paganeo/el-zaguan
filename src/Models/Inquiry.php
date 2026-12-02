<?php

declare(strict_types=1);

namespace App\Models;

use DateTimeImmutable;
use DateTimeZone;
use PDO;

final class Inquiry
{
    public const VALID_TYPES = ['private_event', 'catering', 'contact'];
    public const VALID_STATUSES = ['new', 'reviewed', 'archived'];

    /**
     * @param array<string, mixed> $input
     * @return array{ok: bool, errors: array<string, string>, data: array<string, mixed>}
     */
    public static function validate(array $input, string $type): array
    {
        $errors = [];
        if (!in_array($type, self::VALID_TYPES, true)) {
            $errors['form'] = 'Invalid inquiry type.';
        }

        $name = self::clean((string) ($input['full_name'] ?? ''), 120);
        if (mb_strlen($name) < 2) {
            $errors['full_name'] = 'Please enter your name (at least 2 characters).';
        }

        $contact = self::clean((string) ($input['contact_value'] ?? ''), 160);
        if (mb_strlen($contact) < 5) {
            $errors['contact_value'] = 'Please enter a valid phone number or email address.';
        }

        $eventDate = trim((string) ($input['event_date'] ?? ''));
        if ($eventDate !== '') {
            $tz = new DateTimeZone('America/Managua');
            $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $eventDate, $tz);
            if (!$parsed || $parsed->format('Y-m-d') !== $eventDate) {
                $errors['event_date'] = 'Please enter a valid date.';
            }
        }

        $guestRaw = trim((string) ($input['guest_count'] ?? ''));
        $guestCount = null;
        if ($guestRaw !== '') {
            $num = is_numeric($guestRaw) ? (int) $guestRaw : 0;
            if ($num < 1 || $num > 500) {
                $errors['guest_count'] = 'Please enter an estimated guest count between 1 and 500.';
            } else {
                $guestCount = $num;
            }
        }

        $message = self::clean((string) ($input['message'] ?? ''), 1500);
        if (mb_strlen($message) < 5) {
            $errors['message'] = 'Please include a short message with your inquiry details.';
        }

        return [
            'ok' => $errors === [],
            'errors' => $errors,
            'data' => [
                'inquiry_type' => $type,
                'full_name' => $name,
                'contact_value' => $contact,
                'event_date' => $eventDate !== '' ? $eventDate : null,
                'guest_count' => $guestCount,
                'message' => $message,
            ],
        ];
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function create(PDO $pdo, array $data): int
    {
        $stmt = $pdo->prepare(
            'INSERT INTO inquiries (inquiry_type, full_name, contact_value, event_date, guest_count, message, status)
             VALUES (:type, :name, :contact, :event_date, :guests, :msg, \'new\')'
        );
        $stmt->execute([
            ':type' => $data['inquiry_type'],
            ':name' => $data['full_name'],
            ':contact' => $data['contact_value'],
            ':event_date' => $data['event_date'],
            ':guests' => $data['guest_count'],
            ':msg' => $data['message'],
        ]);
        return (int) $pdo->lastInsertId();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function listForStaff(PDO $pdo): array
    {
        $stmt = $pdo->query('SELECT id, inquiry_type, full_name, contact_value, event_date, guest_count, message, status, created_at FROM inquiries ORDER BY id DESC LIMIT 100');
        return $stmt ? $stmt->fetchAll() : [];
    }

    public static function updateStatus(PDO $pdo, int $id, string $status): bool
    {
        if ($id <= 0 || !in_array($status, self::VALID_STATUSES, true)) {
            return false;
        }
        $stmt = $pdo->prepare('UPDATE inquiries SET status = :status WHERE id = :id');
        return $stmt->execute([':status' => $status, ':id' => $id]);
    }

    private static function clean(string $value, int $max): string
    {
        $clean = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value) ?? '';
        return mb_substr(preg_replace('/\s+/u', ' ', trim($clean)) ?? '', 0, $max);
    }
}
