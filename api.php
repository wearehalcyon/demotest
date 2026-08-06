<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/config.php';

use App\DTO\LeadDTO;
use App\DTO\StatusFilterDTO;
use App\Exception\CrmApiException;
use App\Service\CrmApiClient;

$action = $_GET['action'] ?? '';
$client = new CrmApiClient(CRM_BASE_URL, API_TOKEN);

$rawInput  = file_get_contents('php://input');
$inputData = json_decode((string) $rawInput, true) ?? [];

switch ($action) {
    case 'addlead':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['status' => false, 'error' => 'Method not allowed']);
            exit;
        }

        try {
            $lead = LeadDTO::fromArray($inputData, getUserIP(), getLandingUrl());
            $result = $client->addLead($lead);
            echo json_encode($result);
        } catch (\InvalidArgumentException $e) {
            http_response_code(400);
            echo json_encode(['status' => false, 'error' => $e->getMessage()]);
        } catch (CrmApiException $e) {
            http_response_code($e->getHttpCode());
            echo json_encode(['status' => false, 'error' => $e->getMessage()]);
        } catch (\Throwable $e) {
            http_response_code(500);
            echo json_encode(['status' => false, 'error' => 'Internal Server Error']);
        }
        break;

    case 'getstatuses':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['status' => false, 'error' => 'Method not allowed']);
            exit;
        }

        try {
            $filter = StatusFilterDTO::fromArray($inputData);
            $result = $client->getStatuses($filter);
            echo json_encode($result);
        } catch (CrmApiException $e) {
            http_response_code($e->getHttpCode());
            echo json_encode(['status' => false, 'error' => $e->getMessage()]);
        } catch (\Throwable $e) {
            http_response_code(500);
            echo json_encode(['status' => false, 'error' => 'Internal Server Error']);
        }
        break;

    default:
        http_response_code(404);
        echo json_encode(['status' => false, 'error' => 'Action not found']);
        break;
}