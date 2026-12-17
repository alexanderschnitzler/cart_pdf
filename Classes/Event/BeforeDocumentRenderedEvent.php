<?php

declare(strict_types=1);

namespace Extcode\CartPdf\Event;

/*
 * This file is part of the package extcode/cart-pdf.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

use Extcode\Cart\Domain\Model\Order\Item as OrderItem;

/**
 * Dispatched at the start of PdfService::renderDocument().
 * Variables assigned here are available in every template part of the document
 * (header, footer, letterhead, body and order parts).
 * The settings are those of this PDF type (plugin.tx_cartpdf.<pdfType>); listeners may change them for this document only.
 */
final class BeforeDocumentRenderedEvent
{
    private array $variables = [];

    public function __construct(
        private readonly OrderItem $orderItem,
        private readonly string $pdfType,
        private array $settings = [],
    ) {}

    public function getOrderItem(): OrderItem
    {
        return $this->orderItem;
    }

    public function getPdfType(): string
    {
        return $this->pdfType;
    }

    public function assign(string $name, mixed $value): void
    {
        $this->variables[$name] = $value;
    }

    public function getVariables(): array
    {
        return $this->variables;
    }

    public function getSettings(): array
    {
        return $this->settings;
    }

    public function setSettings(array $settings): void
    {
        $this->settings = $settings;
    }
}
