# Page & Component Conventions — Restaurante El Zaguán

Use these rules whenever creating new pages, dish views, or sections on `https://elzaguangranada.com/`:

## 1. Reservation Buttons (In-Page Modal)
- **Never** link "Reserve" / "Reserve a Table" / "Request a Table" buttons back to `/#reservations` on the homepage.
- Always render the global reservation modal (`#ez-reserve-modal`, automatically included via `src/Views/partials/footer.php`) by adding the `data-open-reserve` attribute:
  ```html
  <a class="button button-dark" href="#ez-reserve-modal" data-open-reserve>
    Reserve a Table <i data-lucide="arrow-right" class="icon" aria-hidden="true"></i>
  </a>
  ```
- This ensures guests stay on the current page and can submit their table request immediately.

## 2. WhatsApp Ordering Buttons (Pre-Filled Spanish Message)
- Always generate WhatsApp ordering links with `App\Support\Html::whatsappOrderUrl()`:
  - **Dish / Product pages (`/menu/{slug}/`):** Pass the dish name and USD price so the customer sends a Spanish order message for that specific dish:
    ```php
    $whatsappUrl = Html::whatsappOrderUrl((string) $item['name'], (string) $item['price_usd']);
    // Produces: https://api.whatsapp.com/send?phone=50584636975&text=Hola%2C%20me%20gustar%C3%ADa%20ordenar%20el%20platillo%3A%20...
    ```
  - **General pages (header, footer, menu index, category pages):** Call `Html::whatsappOrderUrl()` with no arguments to pre-fill `"Hola, me gustaría hacer un pedido en Restaurante El Zaguán."`.

## 3. URLs, Icons & Encoding
- **Trailing slashes:** All public page URLs must use `Html::url('/path')` and end with `/` (e.g., `https://elzaguangranada.com/journal/story-of-el-zaguan/`).
- **Icons:** Use self-hosted **Lucide** icons (`<i data-lucide="icon-name" class="icon" aria-hidden="true"></i>`); avoid raw Unicode arrow symbols (`→`, `↗`, `←`) in buttons or links.
- **Encoding:** Save all `.php` files as **UTF-8 without BOM**.
