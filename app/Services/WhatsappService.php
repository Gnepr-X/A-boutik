<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsappService
{
    private string $token;
    private string $phoneNumberId;
    private string $adminNumber;
    private string $apiVersion;

    public function __construct()
    {
        $this->token = config('services.whatsapp.token');
        $this->phoneNumberId = config('services.whatsapp.phone_number_id');
        $this->adminNumber = config('services.whatsapp.admin_number');
        $this->apiVersion = config('services.whatsapp.api_version');
    }

    /**
     * Notifie l'admin qu'une preuve de paiement vient d'être envoyée.
     */
    public function notifyAdminNewPaymentProof(Order $order): void
    {
        $message = "🔔 *Nouvelle preuve de paiement*\n\n"
            . "Commande : {$order->order_number}\n"
            . "Client : {$order->customer_name}\n"
            . "Téléphone : {$order->customer_phone}\n"
            . "Montant : " . number_format($order->total_amount, 0, ',', ' ') . " FCFA\n\n"
            . "Merci de vérifier et valider depuis l'espace admin.";

        $this->send($this->adminNumber, $message);

        $order->update(['whatsapp_notified_at' => now()]);
    }

    /**
     * Notifie le client que sa commande est confirmée.
     */
    public function notifyCustomerOrderConfirmed(Order $order): void
    {
        $message = "✅ *Commande confirmée*\n\n"
            . "Bonjour {$order->customer_name}, votre paiement pour la commande {$order->order_number} a été validé.\n"
            . "Montant : " . number_format($order->total_amount, 0, ',', ' ') . " FCFA\n\n"
            . "Votre commande est en cours de préparation. Merci pour votre confiance !";

        $this->send($order->customer_phone, $message);
    }

    /**
     * Notifie le client que sa preuve de paiement a été rejetée.
     */
    public function notifyCustomerPaymentRejected(Order $order): void
    {
        $reason = $order->payment?->rejection_reason ?? 'Non précisé';

        $message = "⚠️ *Paiement non validé*\n\n"
            . "Bonjour {$order->customer_name}, votre preuve de paiement pour la commande {$order->order_number} n'a pas pu être validée.\n\n"
            . "Motif : {$reason}\n\n"
            . "Merci de renvoyer une nouvelle preuve depuis votre lien de commande.";

        $this->send($order->customer_phone, $message);
    }

    /**
     * Notifie le client d'un changement de statut logistique (expédiée / livrée).
     */
    public function notifyCustomerOrderStatusUpdated(Order $order): void
    {
        $label = match ($order->status) {
            'shipped' => 'expédiée 🚚',
            'delivered' => 'livrée 📦',
            default => $order->status,
        };

        $message = "📦 *Mise à jour de commande*\n\n"
            . "Bonjour {$order->customer_name}, votre commande {$order->order_number} est désormais *{$label}*.";

        $this->send($order->customer_phone, $message);
    }

    /**
     * Envoie un message texte WhatsApp via l'API Cloud Meta.
     * Le numéro est normalisé au format international sans "+" ni espaces.
     */
    private function send(string $rawNumber, string $message): bool
    {
        $to = $this->normalizeNumber($rawNumber);

        if (empty($this->token) || empty($this->phoneNumberId)) {
            Log::warning('[WhatsApp] Configuration manquante (token ou phone_number_id) — message non envoyé.', [
                'to' => $to,
            ]);
            return false;
        }

        try {
            $response = Http::withToken($this->token)
                ->post("https://graph.facebook.com/{$this->apiVersion}/{$this->phoneNumberId}/messages", [
                    'messaging_product' => 'whatsapp',
                    'recipient_type' => 'individual',
                    'to' => $to,
                    'type' => 'text',
                    'text' => [
                        'preview_url' => false,
                        'body' => $message,
                    ],
                ]);

            if ($response->failed()) {
                Log::error('[WhatsApp] Échec de l\'envoi', [
                    'to' => $to,
                    'status' => $response->status(),
                    'body' => $response->json(),
                ]);
                return false;
            }

            return true;
        } catch (\Throwable $e) {
            Log::error('[WhatsApp] Exception lors de l\'envoi : ' . $e->getMessage(), ['to' => $to]);
            return false;
        }
    }

    /**
     * Convertit un numéro local (ex: "07 00 00 00 00") en format international
     * pour la Côte d'Ivoire (ex: "2250700000000"). Si le numéro contient déjà
     * un indicatif pays, il est simplement nettoyé.
     */
    private function normalizeNumber(string $number): string
    {
        // Supprime tout sauf les chiffres
        $digits = preg_replace('/\D/', '', $number);

        // Déjà au format international (commence par 225 et a la bonne longueur)
        if (str_starts_with($digits, '225') && strlen($digits) >= 12) {
            return $digits;
        }

        // Numéro local ivoirien à 10 chiffres (ex: 0700000000) → ajoute l'indicatif
        if (strlen($digits) === 10) {
            return '225' . ltrim($digits, '0');
        }

        // Cas par défaut : renvoie tel quel, nettoyé
        return $digits;
    }
}