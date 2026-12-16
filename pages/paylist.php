<?php
  $payFlashOk = $_SESSION['flash_ok'] ?? null;
  $payFlashErr = $_SESSION['flash_err'] ?? null;
  unset($_SESSION['flash_ok'], $_SESSION['flash_err']);
  $payErrText = isset($error) && $error ? $error : $payFlashErr;
?>
<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc"><?=\core\Security::escape($name)?></div>
  </div>
</div>

<?php if (!empty($payErrText)): ?>
  <div class="lplate warning mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
      <?=\core\Security::escape($payErrText)?>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if (!empty($payFlashOk)): ?>
  <div class="lplate succes mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
      <?=\core\Security::escape($payFlashOk)?>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if ($type == 'heart'):
  $heartPacks = [
    1 => ['hearts' => '500 сердечек',     'coins' => 1],
    2 => ['hearts' => '5 000 сердечек',   'coins' => 10],
    3 => ['hearts' => '50 000 сердечек',  'coins' => 100],
    4 => ['hearts' => '500 000 сердечек', 'coins' => 1000],
  ];
?>
  <?php foreach ($heartPacks as $packId => $pack): ?>
    <div class="msg mrg_msg1 mt5 c_brown4">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
        <div class="ui_row">
          <div class="ui_row_ico">
            <img src="/view/image/icons/heart.png" width="28" height="28" alt="">
          </div>
          <div class="ui_row_body">
            <div class="ui_row_title">
              <span class="pay_coin"><?=$pack['hearts']?></span>
            </div>
            <div class="ui_row_sub">Курс 1 : 500</div>
          </div>
          <div class="ui_row_act">
            <form method="POST" action="/paylist?type=heart" class="inline_form">
              <?=\core\Security::csrfField()?>
              <input type="hidden" name="buy_hearts" value="<?=$packId?>">
              <button type="submit" class="bbtn_submit compact">
                <span class="bbtn"><span class="br"><span class="bc">Купить <img class="price_img" src="/view/image/icons/coin.png" alt=""><?=$pack['coins']?></span></span></span>
              </button>
            </form>
          </div>
        </div>
      </div></div></div></div></div>
    </div>
  <?php endforeach; ?>

  <div class="msg mrg_msg1 mt5 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_12">
      Здесь можно обменять монеты на сердечки по курсу 1 : 500.
    </div></div></div></div></div>
  </div>

<?php elseif ($type == 'coin'): ?>
  <div class="msg mrg_msg1 mt10 c_orange4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <img class="mt5 mb7" src="/view/image/action/show.jpg" alt="">
      <div class="c_brown3 font_14 mb5">
        <?php if ($rem_coins <= 0): ?>
          На выставке сегодня больше нет <img src="/view/image/icons/coin.png" class="price_img" alt=""> монет
        <?php else: ?>
          Сегодня на Выставке осталось ещё <img src="/view/image/icons/coin.png" class="price_img" alt=""><b><?=(int)$rem_coins?></b> <?=\core\Core::numWord((int)$rem_coins, 'монета', 'монеты', 'монет')?>
        <?php endif; ?>
      </div>
      <?php if ($rem_coins > 0): ?>
        <div class="cntr">
          <form method="POST" action="/paylist?type=coin" class="inline_form">
            <?=\core\Security::csrfField()?>
            <input type="hidden" name="buy_coins" value="1">
            <button type="submit" class="bbtn_submit compact">
              <span class="bbtn mt5 mb5"><span class="br"><span class="bc">Получить за <img class="price_img" src="/view/image/icons/heart.png" alt=""><?=(int)$price?></span></span></span>
            </button>
          </form>
        </div>
      <?php endif; ?>
    </div></div></div></div></div>
  </div>

  <div class="msg mrg_msg1 mt5 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_12">
      Здесь можно забрать оставшиеся на сегодня монеты с выставок досрочно за сердечки.
    </div></div></div></div></div>
  </div>

<?php else: ?>
  <div class="marea mt10">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="mbtn"><div class="mb_r"><div class="mb_c">
        <a href="/paylist?type=heart" class="mb_ttl heart">
          <span>Купить сердечки</span>
          <span class="mbtn_meta"><img class="price_img" src="/view/image/icons/coin.png" alt=""><img class="price_img" src="/view/image/icons/forward.png" width="12" height="12" alt=""><img class="price_img" src="/view/image/icons/heart.png" alt=""></span>
        </a>
      </div></div></div>
      <div class="mbtn"><div class="mb_r"><div class="mb_c">
        <a href="/paylist?type=coin" class="mb_ttl coin">
          <span>Обменник выставок</span>
          <span class="mbtn_meta"><img class="price_img" src="/view/image/icons/heart.png" alt=""><img class="price_img" src="/view/image/icons/forward.png" width="12" height="12" alt=""><img class="price_img" src="/view/image/icons/coin.png" alt=""></span>
        </a>
      </div></div></div>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<div class="marea mt10">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c">
      <a href="/<?=\core\Security::escape($back)?>" class="mb_ttl back"><span>Назад</span></a>
    </div></div></div>
  </div></div></div></div></div>
</div>
