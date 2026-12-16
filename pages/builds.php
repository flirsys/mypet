<?php
  $bFlashOk = $_SESSION['flash_ok'] ?? null;
  $bFlashErr = $_SESSION['flash_err'] ?? null;
  unset($_SESSION['flash_ok'], $_SESSION['flash_err']);
  $okMsg = !empty($success) ? $success : $bFlashOk;
  $errMsg = !empty($error) ? $error : $bFlashErr;
?>
<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc">Постройки клуба <?=\core\Security::escape($club['name'])?></div>
  </div>
</div>

<?php if (!empty($okMsg)): ?>
  <div class="lplate succes mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
      <?=\core\Security::escape($okMsg)?>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if (!empty($errMsg)): ?>
  <div class="lplate warning mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
      <?=\core\Security::escape($errMsg)?>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if (!empty($isClubMember)): ?>
  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 cntr font_13">
      <span class="stat_pair">
        <span>Казна:</span>
        <span class="stat_pair_item"><img class="price_img" src="/view/image/icons/coin.png" alt=""><b><?=$core->formatNumber((int)$club['coin'])?></b></span>
        <span class="stat_pair_item"><img class="price_img" src="/view/image/icons/heart.png" alt=""><b><?=$core->formatNumber((int)$club['heart'])?></b></span>
        <a href="/club_budget?id=<?=(int)$club['id']?>" class="darkgreen_link">Пополнить</a>
      </span>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<?php foreach ($builds as $type => $b):
  $bPct = (int)round(($b['level'] / max(1, $b['max'])) * 100);
?>
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="ui_row">
        <a class="ui_row_ico" href="/build?club_id=<?=(int)$club['id']?>&amp;type=<?=(int)$type?>">
          <img src="/view/image/item/<?=$b['img']?>" alt="">
        </a>
        <div class="ui_row_body">
          <div class="ui_row_title">
            <a href="/build?club_id=<?=(int)$club['id']?>&amp;type=<?=(int)$type?>" class="green_dark"><?=\core\Security::escape($b['name'])?></a>
            <span class="lvl_badge <?=$b['level'] >= $b['max'] ? 'green' : ''?>"><?=(int)$b['level']?> / <?=(int)$b['max']?></span>
          </div>
          <div class="ui_row_sub"><?=\core\Security::escape($b['desc'])?></div>
          <div class="prg pdark blue mt2">
            <div class="end"><div class="rate" style="width:<?=$bPct?>%;"><div class="rr"><div class="rl"></div></div></div></div>
          </div>
        </div>
        <div class="ui_row_act">
          <?php if ($canUpgrade && $b['level'] < $b['max']): ?>
            <form method="POST" action="/builds?id=<?=(int)$club['id']?>" class="inline_form">
              <?=\core\Security::csrfField()?>
              <input type="hidden" name="upgrade_build" value="<?=(int)$type?>">
              <input type="hidden" name="type" value="<?=(int)$type?>">
              <button type="submit" class="bbtn_submit compact">
                <span class="bbtn"><span class="br"><span class="bc">Улучшить</span></span></span>
              </button>
            </form>
            <div class="gear_price_sub">
              <span class="stat_pair_item"><img class="price_img" src="/view/image/icons/coin.png" alt=""><?=$core->formatNumber($b['costCoin'])?></span>
              <span class="stat_pair_item"><img class="price_img" src="/view/image/icons/heart.png" alt=""><?=$core->formatNumber($b['costHeart'])?></span>
            </div>
          <?php elseif ($b['level'] >= $b['max']): ?>
            <span class="lvl_badge green">Макс.</span>
          <?php endif; ?>
        </div>
      </div>
    </div></div></div></div></div>
  </div>
<?php endforeach; ?>

<div class="msg mrg_msg1 mt5 c_brown3">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_12">
    Дополнительно <?=(int)$club['level']?> уровень клуба даёт
    <span class="nowrap">+<img src="/view/image/icons/heart.png" class="price_img" alt=""><b><?=(int)$bonuses['level_hearts']?>%</b> к сердечкам</span>
    и <span class="nowrap">+<img src="/view/image/icons/expirience.png" class="price_img" alt=""><b><?=(int)$bonuses['level_exp']?>%</b> к опыту.</span>
  </div></div></div></div></div>
</div>

<div class="marea mt10">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c">
      <a href="/club?id=<?=(int)$club['id']?>" class="mb_ttl back"><span>Назад в клуб</span></a>
    </div></div></div>
  </div></div></div></div></div>
</div>
