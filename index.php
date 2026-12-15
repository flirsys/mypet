<?php
  if (PHP_SAPI === 'cli-server') {
    $reqPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $viewRoot = realpath(__DIR__ . '/view');
    $staticPath = realpath(__DIR__ . $reqPath);
    if ($viewRoot !== false && $staticPath !== false && is_file($staticPath)
        && str_starts_with($staticPath, $viewRoot . DIRECTORY_SEPARATOR)) {
      return false;
    }
  }
  if (PHP_SAPI !== 'cli' && !headers_sent() && extension_loaded('zlib') && !ini_get('zlib.output_compression')) {
    ob_start('ob_gzhandler');
  }
  session_start();
  $start = microtime(true);
  date_default_timezone_set('Europe/Moscow');
  // ini_set('error_reporting', E_ALL);
  // ini_set('display_errors', 1);
  // ini_set('display_startup_errors', 1);
  
  if (!defined('DIR')) define('DIR', __DIR__);
  if (!defined('URL')) define('URL', $_SERVER['REQUEST_URI'] ?? '/');
  if (!defined('QUERY')) define('QUERY', $_SERVER['QUERY_STRING'] ?? "");
  
  spl_autoload_register(function ($class) {
    $file = DIR . '/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) {
      require_once $file;
    } else {
      $parts = explode('\\', $class);
      $fileLower = DIR . '/' . strtolower($parts[0]) . '/' . strtolower($parts[1] ?? '') . '.php';
      if (file_exists($fileLower)) {
        require_once $fileLower;
      }
    }
  });

  $url_path = parse_url(URL, PHP_URL_PATH);
  $url_path = trim($url_path, '/');
  $url_parts = explode('/', $url_path);
  $url = preg_replace('/[^a-z0-9_]/i', '', $url_parts[0] ?? '') ?: 'home';

  $core = new core\Core();
  
  if(!$core->user){
    if($url !== 'start') {
      $url = "login";
    }
  } else {
    if($core->user['pet'] === null){
      $url = 'start';
    }else{
      $mess = new core\Messages();
    }
  }

  if (file_exists(DIR . "/action/$url.php")) {
    include_once DIR . "/action/$url.php";
  }
  if (!file_exists(DIR . "/pages/$url.php")) {
    $url = "home";
  }
  $page = "pages/$url.php";

  
?>
<!DOCTYPE html>
<html lang="ru" xmlns="http://www.w3.org/1999/xhtml">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= !empty($page_title) ? htmlspecialchars($page_title) . ' - MyPet' : 'MyPet' ?></title>
    <link rel="icon" href="/view/image/avatar_icon.png" type="image/png">

    <?php $verstyles = @filemtime(DIR . '/view/style/style.css') ?: 4; ?>
    <link href="/view/style/style.css?ver=<?=$verstyles?>" rel="stylesheet" type="text/css" />
  </head>
  <body>
    
    <?php if($core->user && $core->user['pet'] !== null){
      include_once DIR."/icl/top.php";
    } ?>

    <div class="container">
      <main>
        <?php if (!empty($core->dailyGiftInfo)) { $dg = $core->dailyGiftInfo; ?>
          <div class="msg mrg_msg1 mt10 c_brown">
            <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
              <span class="darkgreen_link">
                Ежедневный подарок (день <?=$dg['day_in_cycle']?> из 7, серия: <?=$dg['streak']?>):
                <img class="price_img" src="/view/image/icons/coin.png" alt=""><?=$dg['coins']?> монет!
                <?php if (!empty($dg['part_name'])): ?>
                  <br>Бонус за 7-й день: деталь коллекции <b><?=htmlspecialchars($dg['part_name'])?></b>!
                <?php endif; ?>
                <br>Заходите каждый день, чтобы увеличивать награду.
              </span>
            </div></div></div></div></div>
          </div>
        <?php } ?>
        <?php include_once DIR."/".$page; ?>
      </main>
    </div>

    <?php if($core->user && $core->user['pet'] !== null){
      include_once DIR."/icl/bottom.php";
    } ?>

    <div class="small mt20 mb20 c_lbrown cntr td_un">
      <?php
        $end = microtime(true);
        $loadTime = $end - $start;
        $currentTime = date("H:i:s");
        $onlineCount = $core->getOnlineCount();
      ?>
			<div class="mb10">
        <?php if ($core->user && $core->user['pet'] !== null) { ?>
          <a href="/settings" class="ib mlr8">Настройки</a>
          <a href="/online" class="ib mlr8">Онлайн: <?=$onlineCount?></a>
          <a href="/about" class="ib mlr8">Об игре</a>
        <?php } else { ?>
          Онлайн: <?=$onlineCount?>
        <?php } ?>
      </div>
  	  <div class="mt5 mb5">
			  <?=round($loadTime, 4)?> сек, <?=$currentTime?><br>
			  <a href="https://github.com/flirsys/mypet" target="_blank">MyPet</a> © 2026<br>
        v1.0.0
		  </div>
  	  <div class="mt10 mb5">
			  <div class="mt10">
          <a target="_blank" href="http://mpets.mobi">Оригинал</a>
        </div>
      </div>
    </div>
    <div class="ovh">
	    <br>
    </div>
  </body>
</html>