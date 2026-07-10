<?php
class BatchReporterClient {

    private $baseUrl;
    private $tokenFile;
    private $username;
    private $password;

    function __construct(){
        $this->baseUrl   = rtrim(BATCH_REPORTER_BASEURL, '/');
        $this->tokenFile = BATCH_REPORTER_TOKEN_FILE;
        $this->username  = BATCH_REPORTER_USERNAME;
        $this->password  = BATCH_REPORTER_PASSWORD;
    }

    private function loadTokens(){
        if(!file_exists($this->tokenFile)) return null;
        $data = json_decode(file_get_contents($this->tokenFile), true);
        if(!is_array($data)) return null;
        return $data;
    }

    private function saveTokens($accessToken, $refreshToken, $ttlSeconds = 840){
        $dir = dirname($this->tokenFile);
        if(!is_dir($dir)) mkdir($dir, 0755, true);
        file_put_contents($this->tokenFile, json_encode([
            'access_token'  => $accessToken,
            'refresh_token' => $refreshToken,
            'expires_at'    => time() + $ttlSeconds,
        ], JSON_PRETTY_PRINT), LOCK_EX);
    }

    private function login(){
        $url  = $this->baseUrl . BATCH_REPORTER_LOGIN_PATH;
        $body = json_encode([
            'username' => $this->username,
            'password' => $this->password,
        ]);
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $body,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json', 'Accept: application/json'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER         => true,
            CURLOPT_TIMEOUT        => 10,
            CURLOPT_CONNECTTIMEOUT => 5,
        ]);
        $response   = curl_exec($ch);
        $httpCode   = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        curl_close($ch);

        if($httpCode < 200 || $httpCode >= 300) return false;

        $headers = substr($response, 0, $headerSize);
        $body    = json_decode(substr($response, $headerSize), true);

        $accessToken  = $body['data']['token'] ?? $body['data']['access_token'] ?? $body['access_token'] ?? $body['token'] ?? null;
        $refreshToken = $this->extractCookie($headers, 'refresh_token');

        if(!$accessToken) return false;

        $this->saveTokens($accessToken, $refreshToken ?: '');
        return $accessToken;
    }

    private function refresh($refreshToken){
        $url = $this->baseUrl . BATCH_REPORTER_REFRESH_PATH;
        $ch  = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => '',
            CURLOPT_HTTPHEADER     => ['Accept: application/json'],
            CURLOPT_COOKIE         => 'refresh_token=' . $refreshToken,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER         => true,
            CURLOPT_TIMEOUT        => 10,
            CURLOPT_CONNECTTIMEOUT => 5,
        ]);
        $response   = curl_exec($ch);
        $httpCode   = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        curl_close($ch);

        if($httpCode < 200 || $httpCode >= 300) return false;

        $headers = substr($response, 0, $headerSize);
        $body    = json_decode(substr($response, $headerSize), true);

        $newAccess  = $body['data']['token'] ?? $body['data']['access_token'] ?? $body['access_token'] ?? $body['token'] ?? null;
        $newRefresh = $this->extractCookie($headers, 'refresh_token') ?: $refreshToken;

        if(!$newAccess) return false;

        $this->saveTokens($newAccess, $newRefresh);
        return $newAccess;
    }

    private function extractCookie($headers, $name){
        if(preg_match('/Set-Cookie:\s*' . preg_quote($name, '/') . '=([^;\s]+)/i', $headers, $m)){
            return $m[1];
        }
        return null;
    }

    private function getAccessToken(){
        $tokens = $this->loadTokens();

        if($tokens && !empty($tokens['access_token'])){
            if(time() < ($tokens['expires_at'] ?? 0) - 60){
                return $tokens['access_token'];
            }
            if(!empty($tokens['refresh_token'])){
                $newToken = $this->refresh($tokens['refresh_token']);
                if($newToken) return $newToken;
            }
        }

        return $this->login();
    }

    private function apiPost($path, $postBody = []){
        $token = $this->getAccessToken();
        if(!$token) return null;

        $tokens  = $this->loadTokens();
        $refresh = $tokens['refresh_token'] ?? '';

        $url     = $this->baseUrl . $path;
        $jsonBody = json_encode($postBody);

        $response = $this->doPost($url, $jsonBody, $token, $refresh);
        if($response === null) return null;

        if($response['http_code'] === 401){
            $token = $this->login();
            if(!$token) return null;
            $tokens  = $this->loadTokens();
            $refresh = $tokens['refresh_token'] ?? '';
            $response = $this->doPost($url, $jsonBody, $token, $refresh);
            if($response === null) return null;
        }

        if($response['http_code'] < 200 || $response['http_code'] >= 300) return null;

        return json_decode($response['body'], true);
    }

    private function doPost($url, $jsonBody, $token, $refreshCookie){
        $ch = curl_init($url);
        $headers = [
            'Content-Type: application/json',
            'Accept: application/json',
            'Authorization: Bearer ' . $token,
        ];
        $opts = [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $jsonBody,
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_CONNECTTIMEOUT => 5,
        ];
        if($refreshCookie){
            $opts[CURLOPT_COOKIE] = 'refresh_token=' . $refreshCookie;
        }
        curl_setopt_array($ch, $opts);
        $response = curl_exec($ch);
        if($response === false){
            curl_close($ch);
            return null;
        }
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        return ['http_code' => $httpCode, 'body' => $response];
    }

    /**
     * Fetch IBC tank data dari Batch Reporter API (POST, dengan pagination).
     * $statusFilter: filter material_type, kosong = semua.
     */
    function fetchIbcTanks($statusFilter = ''){
        $all  = [];
        $page = 1;
        $size = 100;

        while(true){
            $body = [
                'page'    => $page,
                'entries' => $size,
            ];
            if($statusFilter !== ''){
                $body['status'] = $statusFilter;
            }

            $result = $this->apiPost(BATCH_REPORTER_IBC_PATH, $body);
            if(!is_array($result)) break;

            $items = $result['data']['table']['items'] ?? [];
            if(!is_array($items) || empty($items)) break;

            foreach($items as $item){
                $all[] = $item;
            }

            $total = (int)($result['data']['table']['total'] ?? 0);
            if(count($all) >= $total) break;
            $page++;
            if($page > 50) break;
        }

        return $all;
    }

    /**
     * Ambil SEMUA data monitoring dari API, grouped per tanggal (start_time).
     * Return: [ 'YYYY-MM-DD' => ['tipping' => [...], 'spare_bulk' => [...]], ... ]
     */
    function fetchAllMonitoringData(){
        $all = $this->fetchIbcTanks();
        if(empty($all)) return [];

        $byDate = [];

        foreach($all as $item){
            $type         = $item['material_type'] ?? '';
            $qty          = (float)($item['qty'] ?? 0);
            $batchSize    = (float)($item['batch_size'] ?? 0);
            $materialCode = trim($item['material_code'] ?? '');
            $batchNo      = trim($item['batch_no'] ?? '');
            $startTime    = $item['start_time'] ?? '';

            if($materialCode === '' || $batchNo === '') continue;
            if($type !== 'tip_minor' && $type !== 'batched') continue;
            if($batchSize > 0 && $qty < $batchSize - 3) continue;

            if(!$startTime || $startTime === '0001-01-01T00:00:00Z') continue;
            try {
                $dt = new DateTime($startTime);
                $dt->setTimezone(new DateTimeZone(DEFAULT_TIMEZONE));
                $date = $dt->format('Y-m-d');
            } catch(Exception $e){ continue; }

            if(!isset($byDate[$date])) $byDate[$date] = ['tipping' => [], 'spare_bulk' => []];

            $record = ['material_code' => $materialCode, 'batch_no' => $batchNo];

            if($type === 'tip_minor'){
                $byDate[$date]['tipping'][] = $record;
            } else {
                $byDate[$date]['spare_bulk'][] = $record;
            }
        }

        return $byDate;
    }

    /**
     * Ambil status discharge (produk/batch yang sedang discharging) untuk satu line.
     * Body request pakai "machine_no" = kode line apa adanya (mis. "A"), BUKAN kode train
     * (K1G#P01) - endpoint mengembalikan data kosong kalau dikasih kode train.
     * Return: ['produk' => discharging_bulk_code, 'batch_running' => discharging_batch_no,
     *          'batch_ruah' => batching_batch_no, 'raw' => [...]] atau null.
     */
    function fetchDischargeLine($lineCode){
        $result = $this->apiPost(BATCH_REPORTER_DISCHARGE_PATH, ['machine_no' => $lineCode]);
        $discharge = $result['data']['discharge'] ?? null;
        if(!is_array($discharge)) return null;

        $batchNo   = trim($discharge['discharging_batch_no']   ?? '');
        $bulkCode  = trim($discharge['discharging_bulk_code']  ?? '');
        $ruahBatch = trim($discharge['batching_batch_no']      ?? '');
        if($batchNo === '' && $bulkCode === '') return null;

        return [
            'produk'        => $bulkCode,
            'batch_running' => $batchNo,
            'batch_ruah'    => $ruahBatch,
            'raw'           => $discharge,
        ];
    }

    /**
     * Ambil status discharge untuk banyak line sekaligus (satu request per line).
     * Return: [ 'A' => ['produk'=>.., 'batch_running'=>..], ... ] (line yang gagal/kosong dilewati)
     */
    function fetchAllDischargeLines(array $lineCodes){
        $out = [];
        foreach($lineCodes as $ln){
            try {
                $data = $this->fetchDischargeLine($ln);
                if($data) $out[$ln] = $data;
            } catch(Exception $e) { /* skip line yang gagal, jangan gagalkan semua */ }
        }
        return $out;
    }
}
