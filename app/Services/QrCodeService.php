<?php

namespace App\Services;

class QrCodeService
{
    /**
     * Generate an SVG data URI or URL for an order / garment identity verification.
     */
    public function generateForOrder(string $orderNumber, string $verificationCode): string
    {
        $payload = route('orders.verify', ['number' => $orderNumber, 'code' => $verificationCode]);
        $encoded = urlencode($payload);
        return "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={$encoded}&color=0B0F17";
    }

    /**
     * Generate SVG QR representation directly.
     */
    public function generateDirectBadgeSvg(string $label, string $code): string
    {
        $escapedLabel = htmlspecialchars($label);
        $escapedCode = htmlspecialchars($code);

        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 240 240" width="240" height="240">
  <rect width="240" height="240" rx="16" fill="#0B0F17" stroke="#7C3AED" stroke-width="2"/>
  <rect x="20" y="20" width="60" height="60" fill="#7C3AED" rx="6"/>
  <rect x="30" y="30" width="40" height="40" fill="#0B0F17" rx="3"/>
  <rect x="40" y="40" width="20" height="20" fill="#38BDF8" rx="2"/>
  <rect x="160" y="20" width="60" height="60" fill="#7C3AED" rx="6"/>
  <rect x="170" y="30" width="40" height="40" fill="#0B0F17" rx="3"/>
  <rect x="180" y="40" width="20" height="20" fill="#38BDF8" rx="2"/>
  <rect x="20" y="160" width="60" height="60" fill="#7C3AED" rx="6"/>
  <rect x="30" y="170" width="40" height="40" fill="#0B0F17" rx="3"/>
  <rect x="40" y="180" width="20" height="20" fill="#38BDF8" rx="2"/>
  <path d="M100,30 H140 V60 H110 V90 H140 V130 H100 Z" fill="#38BDF8" opacity="0.9"/>
  <path d="M100,150 H130 V180 H160 V210 H110 Z" fill="#7C3AED" opacity="0.9"/>
  <path d="M150,90 H210 V130 H180 V150 H150 Z" fill="#E2E8F0" opacity="0.9"/>
  <rect x="160" y="170" width="20" height="20" fill="#38BDF8"/>
  <text x="120" y="232" font-family="monospace" font-size="10" fill="#94A3B8" text-anchor="middle">{$escapedCode}</text>
</svg>
SVG;
        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }
}

