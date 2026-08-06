<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

use App\DTO\StatusFilterDTO;
use App\Exception\CrmApiException;
use App\Service\CrmApiClient;

$dateFromInput = $_GET['date_from'] ?? date('Y-m-d', strtotime('-30 days'));
$dateToInput   = $_GET['date_to']   ?? date('Y-m-d');

$filter = StatusFilterDTO::fromArray([
    'date_from' => $dateFromInput,
    'date_to'   => $dateToInput
]);

$statusesList = [];
$errorMessage = null;

try {
    $client   = new CrmApiClient(CRM_BASE_URL, API_TOKEN);
    $response = $client->getStatuses($filter);

    if (!empty($response['status']) && isset($response['data'])) {
        $rawStatuses = $response['data'];
        
        // Handle CRM response format where 'data' may arrive as a JSON string
        if (is_string($rawStatuses)) {
            $statusesList = json_decode($rawStatuses, true) ?? [];
        } elseif (is_array($rawStatuses)) {
            $statusesList = $rawStatuses;
        }
    } else {
        $errorMessage = $response['error'] ?? 'CRM API returned invalid status response.';
    }
} catch (CrmApiException $e) {
    $errorMessage = 'CRM Error: ' . $e->getMessage();
} catch (\Throwable $e) {
    $errorMessage = 'System error occurred while fetching statuses.';
}

include 'header.php';
?>
        <main class="w-300">
            <form method="GET" action="statuses.php" class="bg-gray-100 p-4 rounded-lg mb-6 grid grid-cols-12 gap-4 items-end">
                <div class="col-span-12 sm:col-span-5">
                    <label for="date_from" class="block text-xs font-semibold text-gray-700 mb-1">Date From</label>
                    <input type="date" id="date_from" name="date_from" value="<?php echo htmlspecialchars($dateFromInput); ?>" class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-sm outline-none focus:border-indigo-600">
                </div>
                <div class="col-span-12 sm:col-span-5">
                    <label for="date_to" class="block text-xs font-semibold text-gray-700 mb-1">Date To</label>
                    <input type="date" id="date_to" name="date_to" value="<?php echo htmlspecialchars($dateToInput); ?>" class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-sm outline-none focus:border-indigo-600">
                </div>
                <div class="col-span-12 sm:col-span-2">
                    <button type="submit" class="inline-flex gap-x-1 items-center justify-center w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg text-sm cursor-pointer duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4">
                            <path fill-rule="evenodd" d="M3.792 2.938A49.069 49.069 0 0 1 12 2.25c2.797 0 5.54.236 8.209.688a1.857 1.857 0 0 1 1.541 1.836v1.044a3 3 0 0 1-.879 2.121l-6.182 6.182a1.5 1.5 0 0 0-.439 1.061v2.927a3 3 0 0 1-1.658 2.684l-1.757.878A.75.75 0 0 1 9.75 21v-5.818a1.5 1.5 0 0 0-.44-1.06L3.13 7.938a3 3 0 0 1-.879-2.121V4.774c0-.897.64-1.683 1.542-1.836Z" clip-rule="evenodd" />
                        </svg>
                        Filter
                    </button>
                </div>
            </form>

            <?php if ($errorMessage): ?>
                <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-6 text-sm">
                    <strong>Error:</strong> <?php echo htmlspecialchars($errorMessage); ?>
                </div>
            <?php endif; ?>

            <div class="block max-h-[calc(100vh-300px)] overflow-y-auto overflow-x-auto bg-white rounded-xl">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-100 text-gray-700 uppercase text-xs font-bold border-b border-gray-200">
                            <th class="p-3">ID</th>
                            <th class="p-3">Email</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">FTD</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 text-sm text-gray-700">
                        <?php if (empty($statusesList)) : ?>
                            <tr>
                                <td colspan="4" class="p-4 text-center text-gray-500 font-medium">
                                    Leads not found...
                                </td>
                            </tr>
                        <?php else : ?>
                            <?php foreach ($statusesList as $status) : ?>
                                <?php 
                                    $id     = is_array($status) ? ($status['id'] ?? '') : ($status->id ?? '');
                                    $email  = is_array($status) ? ($status['email'] ?? '') : ($status->email ?? '');
                                    $stVal  = is_array($status) ? ($status['status'] ?? '') : ($status->status ?? '');
                                    $ftdVal = is_array($status) ? ($status['ftd'] ?? 0) : ($status->ftd ?? 0);
                                ?>
                                <tr>
                                    <td class="p-3 font-medium text-gray-900">
                                        <?php echo htmlspecialchars((string)$id); ?>
                                    </td>
                                    <td class="p-3">
                                        <?php echo htmlspecialchars($email !== '' ? (string)$email : 'Not Set'); ?>
                                    </td>
                                    <td class="p-3">
                                        <span class="bg-blue-100 text-blue-800 text-xs px-2.5 py-1 rounded font-medium uppercase">
                                            <?php echo htmlspecialchars($stVal !== '' ? (string)$stVal : 'Not Set'); ?>
                                        </span>
                                    </td>
                                    <td class="p-3">
                                        <?php if ((string)$ftdVal === '1') : ?>
                                            <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded font-semibold">1</span>
                                        <?php else: ?>
                                            <span class="bg-gray-200 text-gray-600 text-xs px-2 py-1 rounded font-semibold">0</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
        <footer class="w-full bg-white shadow text-center text-xs font-medium text-gray-500 p-3">
            Leads Test Project &copy <?php echo date('Y'); ?>
        </footer>
    </div>
</body>
</html>