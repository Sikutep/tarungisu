<?php
$file = 'C:/Users/LAILI SAGISAH/.gemini/antigravity/brain/00e71b3b-ac3d-476e-ad21-e170252c6daf/.system_generated/logs/transcript.jsonl';
$lines = file($file);
$lastContent = '';
foreach($lines as $line) {
    $data = json_decode($line, true);
    if(isset($data['tool_calls'])) {
        foreach($data['tool_calls'] as $call) {
            if($call['name'] == 'write_to_file' && strpos($call['args']['TargetFile'], 'dashboard.blade.php') !== false) {
                $lastContent = $call['args']['CodeContent'];
            }
            if($call['name'] == 'replace_file_content' && strpos($call['args']['TargetFile'], 'dashboard.blade.php') !== false) {
                $lastContent = str_replace($call['args']['TargetContent'], $call['args']['ReplacementContent'], $lastContent);
            }
        }
    }
}
file_put_contents('d:/Project/For Sagari/Apps/TarungIsu/resources/views/livewire/dashboard.blade.php', $lastContent);
echo 'Restored!';
