<?php
  $hlFlashOk = $_SESSION['flash_ok'] ?? null;
  $hlFlashErr = $_SESSION['flash_err'] ?? null;
  unset($_SESSION['flash_ok'], $_SESSION['flash_err']);
  $errText = !empty($error) ? $error : $hlFlashErr;
  $okText = !empty($success) ? $success : $hlFlashOk;
?>
<div class="ttl lgreen mrg_ttl mt10 mb10">
  <div class="tr">
    <div class="tc">Предметы в домике</div>
  </div>
</div>

<?php if (!empty($errText)): ?>
  <div class="lplate warning mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
      <?=\core\Security::escape($errText)?>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if (!empty($okText)): ?>
  <div class="lplate succes mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
      <?=\core\Security::escape($okText)?>
    </div></div></div>
  </div>
<?php endif; ?>

<div class="msg mrg_msg1 mt10 mb5 c_brown3">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_13 cntr">
    <span class="stat_pair">
      <span class="stat_pair_item"><img class="price_img" src="/view/image/icons/beauty.png" alt=""><b>+<?=(int)$beauty?></b></span>
      <span class="stat_pair_item"><img class="price_img" src="/view/image/icons/level.png" alt=""><b><?=(int)$all_level?> / 120</b></span>
    </span>
  </div></div></div></div></div>
</div>

<?php
  foreach ($list as $i => $item):
    $lvl = (int)($g_shop['h' . $i] ?? 0);
    $icon = $lvl <= 3 ? 1 : ($lvl <= 6 ? 2 : 3);
    $price = (int)round((($lvl + 1) * 16) ** 1.5);
    $itemRating = $lvl / 2;
?>
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="ui_row">
        <div class="ui_row_ico">
          <img src="/view/image/item/home<?=(int)$i?><?=$icon?>.png" alt="">
        </div>
        <div class="ui_row_body">
          <div class="ui_row_title">
            <span><?=\core\Security::escape($item)?></span>
            <span class="lvl_badge <?=$lvl >= 10 ? 'green' : ($lvl === 0 ? 'muted' : '')?>"><img class="price_img" src="/view/image/icons/level.png" alt=""><?=$lvl?> / 10</span>
          </div>
          <div class="ui_row_sub">
            <span class="stat_pair">
              <span class="nowrap">
                <?php for ($ii = 1; $ii <= 5; $ii++):
                  $s = 1;
                  if ($itemRating >= $ii) $s = 3;
                  elseif ($itemRating > $ii - 1 && $itemRating < $ii) $s = 2;
                ?>
                  <img class="price_img" src="/view/image/icons/star<?=$s?>.png" alt="">
                <?php endfor; ?>
              </span>
              <?php if ($lvl > 0): ?>
                <span class="stat_pair_item orange_dark2 bold">+<img class="price_img" src="/view/image/icons/beauty.png" alt=""><?=$lvl * 10?></span>
              <?php endif; ?>
            </span>
          </div>
        </div>
        <div class="ui_row_act">
          <?php if ($lvl < 10 && $_my): ?>
            <form method="POST" action="/house_list" class="inline_form">
              <?=\core\Security::csrfField()?>
              <input type="hidden" name="up_room" value="<?=(int)$i?>">
              <button type="submit" class="bbtn_submit compact">
                <span class="bbtn"><span class="br"><span class="bc">
                  <?=$lvl < 1 ? 'Купить' : 'Улучшить'?> <img class="price_img" src="/view/image/icons/coin.png" alt=""><?=$price?>
                </span></span></span>
              </button>
            </form>
            <span class="font_12 c_brown3">+<img src="/view/image/icons/beauty.png" class="price_img" alt="">10</span>
          <?php elseif ($lvl >= 10): ?>
            <span class="c_green font_12 bold">Макс.</span>
          <?php endif; ?>
        </div>
      </div>
    </div></div></div></div></div>
  </div>
<?php endforeach; ?>

<div class="marea mt10">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c">
      <a href="/<?=$_my ? 'house' : 'house?id=' . (int)$user['id']?>" class="mb_ttl back"><span>Назад в домик</span></a>
    </div></div></div>
  </div></div></div></div></div>
</div>
