<?php

declare(strict_types=1);

namespace App\Models;

use DateTimeImmutable;
use DateTimeZone;
use PDO;

final class Reservation
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_DECLINED = 'declined';
    public const STATUS_CANCELLED = 'cancelled';

    public const VALID_STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_CONFIRMED,
        self::STATUS_DECLINED,
        self::STATUS_CANCELLED,
    ];

    public const MIN_PARTY_SIZE = 1;
    public const MAX_PARTY_SIZE = 20;

    /**
     * @return array<string, string> Map of "HH:MM" (24h) => human-readable 12h label (12:00 PM – 11:00 PM)
     */
    public static function timeSlots(): array
    {
        $slots = [];
        for ($hour = 12; $hour <= 23; $hour++) {
            foreach ([0, 30] as $min) {
                if ($hour === 23 && $min > 0) {
                    continue;
                }
                $value = sprintf('%02d:%02d', $hour, $min);
                $labelHour = $hour > 12 ? $hour - 12 : $hour;
                $label = sprintf('%d:%02d PM', $labelHour, $min);
                $slots[$value] = $label;
            }
        }
        return $slots;
    }
    public const MAX_ADVANCE_DAYS = 90;

    /**
     * @param array<string, mixed> $input
     * @return array{ok: bool, errors: array<string, string>, data: array<string, mixed>}
     */
    public static function validate(array $input): array
    {
        $errors = [];

        $guestName = self::normalizeText((string) ($input['guest_name'] ?? ''), 120);
        if (mb_strlen($guestName) < 2) {
            $errors['guest_name'] = 'Please enter your full name (at least 2 characters).';
        }

        $emailRaw = trim((string) ($input['contact_email'] ?? ''));
        $phoneRaw = trim((string) ($input['contact_phone'] ?? ''));
        $emailNormalized = '';
        $phoneNormalized = '';

        if ($emailRaw === '') {
            $errors['contact_email'] = 'Please enter your email address.';
        } else {
            $email = filter_var($emailRaw, FILTER_VALIDATE_EMAIL);
            if ($email === false || mb_strlen($email) > 160) {
                $errors['contact_email'] = 'Please enter a valid email address.';
            } else {
                $emailNormalized = strtolower($email);
            }
        }

        if ($phoneRaw === '') {
            $errors['contact_phone'] = 'Please enter your phone number.';
        } else {
            $cleanedPhone = preg_replace('/[^\d+\-\s()]/', '', $phoneRaw) ?? '';
            $digitsOnly = preg_replace('/\D/', '', $cleanedPhone) ?? '';
            if (strlen($digitsOnly) < 7 || strlen($digitsOnly) > 15) {
                $errors['contact_phone'] = 'Please enter a valid phone number (7 to 15 digits).';
            } else {
                $phoneNormalized = mb_substr(preg_replace('/\s+/', ' ', trim($cleanedPhone)) ?? '', 0, 40);
            }
        }

        $contactType = 'both';
        $contactNormalized = mb_substr(trim($emailNormalized . ' · ' . $phoneNormalized), 0, 220);

        $tz = new DateTimeZone('America/Managua');
        $now = new DateTimeImmutable('now', $tz);
        $today = $now->setTime(0, 0);
        $maxDate = $today->modify('+' . self::MAX_ADVANCE_DAYS . ' days');

        $dateStr = trim((string) ($input['requested_date'] ?? ''));
        $timeStr = trim((string) ($input['requested_time'] ?? ''));

        $parsedDate = DateTimeImmutable::createFromFormat('!Y-m-d', $dateStr, $tz);
        if (!$parsedDate || $parsedDate->format('Y-m-d') !== $dateStr) {
            $errors['requested_date'] = 'Please choose a valid date.';
        } elseif ($parsedDate < $today) {
            $errors['requested_date'] = 'Please choose today or a future date.';
        } elseif ($parsedDate > $maxDate) {
            $errors['requested_date'] = 'Reservations can be requested up to 90 days in advance.';
        }

        if (!preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $timeStr)) {
            $errors['requested_time'] = 'Please choose a valid time between 12:00 PM and 11:00 PM.';
        } elseif ($timeStr < '12:00' || $timeStr > '23:00') {
            $errors['requested_time'] = 'Reservations are accepted between 12:00 PM and 11:00 PM.';
        } elseif (empty($errors['requested_date']) && $parsedDate instanceof DateTimeImmutable) {
            $requestedDt = DateTimeImmutable::createFromFormat('Y-m-d H:i', $dateStr . ' ' . $timeStr, $tz);
            if ($requestedDt && $requestedDt < $now->modify('+30 minutes')) {
                $errors['requested_time'] = 'Please request a time at least 30 minutes from now, or call us directly.';
            }
        }

        $partyRaw = $input['party_size'] ?? '';
        $partySize = is_numeric($partyRaw) ? (int) $partyRaw : 0;
        if ($partySize < self::MIN_PARTY_SIZE || $partySize > self::MAX_PARTY_SIZE) {
            $errors['party_size'] = 'Party size must be between 1 and 20 guests. For larger groups, please call us directly.';
        }

        $notes = self::normalizeText((string) ($input['notes'] ?? ''), 500);

        return [
            'ok' => $errors === [],
            'errors' => $errors,
            'data' => [
                'guest_name' => $guestName,
                'contact_value' => $contactNormalized,
                'contact_type' => $contactType,
                'contact_email' => $emailNormalized,
                'contact_phone' => $phoneNormalized,
                'requested_date' => $dateStr,
                'requested_time' => $timeStr,
                'party_size' => $partySize,
                'notes' => $notes !== '' ? $notes : null,
            ],
        ];
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function create(PDO $pdo, array $data): int
    {
        $stmt = $pdo->prepare(
            'INSERT INTO reservations (guest_name, contact_value, contact_type, contact_email, contact_phone, requested_date, requested_time, party_size, notes, status)
             VALUES (:guest_name, :contact_value, :contact_type, :contact_email, :contact_phone, :requested_date, :requested_time, :party_size, :notes, :status)'
        );
        $stmt->execute([
            ':guest_name' => $data['guest_name'],
            ':contact_value' => $data['contact_value'],
            ':contact_type' => $data['contact_type'],
            ':contact_email' => $data['contact_email'],
            ':contact_phone' => $data['contact_phone'],
            ':requested_date' => $data['requested_date'],
            ':requested_time' => $data['requested_time'],
            ':party_size' => $data['party_size'],
            ':notes' => $data['notes'],
            ':status' => self::STATUS_PENDING,
        ]);

        return (int) $pdo->lastInsertId();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function listForStaff(PDO $pdo, ?string $statusFilter = null): array
    {
        if ($statusFilter !== null && in_array($statusFilter, self::VALID_STATUSES, true)) {
            $stmt = $pdo->prepare(
                'SELECT id, guest_name, contact_value, contact_type, contact_email, contact_phone, requested_date, requested_time, party_size, notes, status, staff_note, created_at
                 FROM reservations
                 WHERE status = :status
                 ORDER BY requested_date ASC, requested_time ASC, id DESC
                 LIMIT 200'
            );
            $stmt->execute([':status' => $statusFilter]);
            return $stmt->fetchAll();
        }

        $stmt = $pdo->query(
            'SELECT id, guest_name, contact_value, contact_type, contact_email, contact_phone, requested_date, requested_time, party_size, notes, status, staff_note, created_at
             FROM reservations
             ORDER BY
               CASE status WHEN \'pending\' THEN 0 WHEN \'confirmed\' THEN 1 ELSE 2 END,
               requested_date ASC,
               requested_time ASC,
               id DESC
             LIMIT 200'
        );
        return $stmt ? $stmt->fetchAll() : [];
    }

    public static function updateStatus(PDO $pdo, int $id, string $status, ?string $staffNote = null): bool
    {
        if ($id <= 0 || !in_array($status, self::VALID_STATUSES, true)) {
            return false;
        }
        $normalizedNote = $staffNote !== null ? self::normalizeText($staffNote, 500) : null;
        if ($normalizedNote === '') {
            $normalizedNote = null;
        }

        $stmt = $pdo->prepare(
            'UPDATE reservations SET status = :status, staff_note = :staff_note, updated_at = CURRENT_TIMESTAMP WHERE id = :id'
        );
        return $stmt->execute([
            ':status' => $status,
            ':staff_note' => $normalizedNote,
            ':id' => $id,
        ]);
    }

    public static function purgeOlderThanDays(PDO $pdo, int $days): int
    {
        $cutoff = (new DateTimeImmutable('now', new DateTimeZone('America/Managua')))
            ->modify('-' . max(1, $days) . ' days')
            ->format('Y-m-d');

        $stmt = $pdo->prepare('DELETE FROM reservations WHERE requested_date < :cutoff');
        $stmt->execute([':cutoff' => $cutoff]);
        return $stmt->rowCount();
    }

    private static function normalizeText(string $value, int $maxLength): string
    {
        $clean = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value) ?? '';
        $clean = preg_replace('/\s+/u', ' ', trim($clean)) ?? '';
        return mb_substr($clean, 0, $maxLength);
    }
}
