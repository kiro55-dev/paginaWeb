<?php
// ../api/crearIntentStripe.php
require '../vendor/autoload.php'; // Asegúrate de tener la librería de Stripe instalada

// TU CLAVE SECRETA DE STRIPE (sk_test_...)
$stripe = new \Stripe\StripeClient('sk_test_51Sbo1RLvDXzubxxiXz9E3C6CfNAMpFKzrwUHLJX2XcJRi6NfWVobRLn8Qv8aQQO4MX72Rv9sQuD3opc4eLsqr4Wu00OcR7TiIl');

header('Content-Type: application/json');

try {
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    // Stripe trabaja en la unidad menor de la moneda (céntimos para EUR)
    $amount = $data['amount']; 

    $paymentIntent = $stripe->paymentIntents->create([
        'amount' => $amount,
        'currency' => 'eur',
        'automatic_payment_methods' => ['enabled' => true],
        // Opcional: pasar metadatos del pedido
        'metadata' => ['integration_check' => 'accept_a_payment'],
    ]);

    echo json_encode([
        'clientSecret' => $paymentIntent->client_secret,
    ]);

} catch (Error $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>