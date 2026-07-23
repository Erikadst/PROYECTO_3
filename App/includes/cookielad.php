<?php
$cookieLadApiKey = (string) env('COOKIELAD_API_KEY', '');
$cookieLadColor = '487598';
?>
<!-- V2 COOKIE LAD -->
<script defer src="https://webda.eus/apis/cookielad/loader.js?key=<?= rawurlencode($cookieLadApiKey) ?>&color=<?= $cookieLadColor ?>&v=1.799"></script>
