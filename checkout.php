<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Checkout | LookStylo Clothing';

$errors = [];
$formValues = [
    'door_number' => '',
    'street' => '',
    'area' => '',
    'city' => '',
    'taluk' => '',
    'pincode' => '',
    'district' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !is_string($_POST['csrf_token']) || !verifyCsrf($_POST['csrf_token'])) {
        die('Invalid CSRF token.');
    }

    $readPostedText = static function (string $key): string {
        $value = $_POST[$key] ?? '';
        return is_string($value) ? sanitizeInput($value) : '';
    };
    foreach (array_keys($formValues) as $key) {
        $formValues[$key] = $readPostedText($key);
    }

    foreach ([
        'door_number' => 'Door/Building Number',
        'street' => 'Street',
        'area' => 'Area',
        'city' => 'City/Town',
        'taluk' => 'Block/Taluk',
        'pincode' => 'PIN Code',
        'district' => 'District'
    ] as $key => $label) {
        if ($formValues[$key] === '') {
            $errors[] = $label . ' is required.';
        }
    }
    if ($formValues['pincode'] !== '' && !preg_match('/^[0-9]{6}$/', $formValues['pincode'])) {
        $errors[] = 'PIN Code must be 6 digits.';
    }

    if (empty($errors)) {
        $messageLines = [
            '*Delivery Address*',
            '',
            'Door/Building Number: ' . $formValues['door_number'],
            'Street: ' . $formValues['street'],
            'Area: ' . $formValues['area'],
            'City/Town: ' . $formValues['city'],
            'Block/Taluk: ' . $formValues['taluk'],
            'PIN Code: ' . $formValues['pincode'],
            'District: ' . $formValues['district'],
            'State: Tamil Nadu',
            'Country: India'
        ];

        header('Location: https://wa.me/918680857511?text=' . rawurlencode(implode("\n", $messageLines)));
        exit;
    }
}

include __DIR__ . '/includes/header.php';
?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8">
        <p class="text-sm uppercase tracking-[0.3em] text-purple-700">Delivery details</p>
        <h1 class="mt-2 text-3xl font-bold text-[#301040]">Delivery Details</h1>
    </div>
    <?php if (!empty($errors)): ?>
        <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-disc pl-5">
                <?php foreach ($errors as $error): ?><li><?php echo htmlspecialchars($error); ?></li><?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    <form method="post" class="space-y-6 rounded-3xl border border-gray-200 bg-white p-6 shadow-soft">
            <input type="hidden" name="csrf_token" value="<?php echo csrfToken(); ?>">
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">Door/Building Number *</label>
                    <input type="text" name="door_number" value="<?php echo htmlspecialchars($formValues['door_number'], ENT_QUOTES, 'UTF-8'); ?>" autocomplete="address-line1" required class="w-full rounded-xl border border-gray-300 px-4 py-3">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">Street Name *</label>
                    <input type="text" name="street" value="<?php echo htmlspecialchars($formValues['street'], ENT_QUOTES, 'UTF-8'); ?>" autocomplete="address-line2" required class="w-full rounded-xl border border-gray-300 px-4 py-3">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">Area Name *</label>
                    <input type="text" name="area" value="<?php echo htmlspecialchars($formValues['area'], ENT_QUOTES, 'UTF-8'); ?>" required class="w-full rounded-xl border border-gray-300 px-4 py-3">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">City/Town Name *</label>
                    <input type="text" name="city" value="<?php echo htmlspecialchars($formValues['city'], ENT_QUOTES, 'UTF-8'); ?>" autocomplete="address-level2" required class="w-full rounded-xl border border-gray-300 px-4 py-3">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">Block/Taluk Name *</label>
                    <input type="text" name="taluk" value="<?php echo htmlspecialchars($formValues['taluk'], ENT_QUOTES, 'UTF-8'); ?>" required class="w-full rounded-xl border border-gray-300 px-4 py-3">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">6-Digit PIN Code *</label>
                    <input type="text" name="pincode" value="<?php echo htmlspecialchars($formValues['pincode'], ENT_QUOTES, 'UTF-8'); ?>" inputmode="numeric" autocomplete="postal-code" pattern="[0-9]{6}" maxlength="6" title="Enter a 6-digit PIN code" required class="w-full rounded-xl border border-gray-300 px-4 py-3">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">District Name *</label>
                    <input type="text" name="district" value="<?php echo htmlspecialchars($formValues['district'], ENT_QUOTES, 'UTF-8'); ?>" required class="w-full rounded-xl border border-gray-300 px-4 py-3">
                </div>
            </div>
            <p class="rounded-xl bg-gray-50 px-4 py-3 text-sm text-gray-700"><strong>State:</strong> Tamil Nadu <span aria-hidden="true">&middot;</span> <strong>Country:</strong> India</p>
            <button type="submit" class="w-full rounded-full bg-green-700 px-4 py-3 font-semibold text-white hover:bg-green-800">Send Address to WhatsApp</button>
    </form>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>