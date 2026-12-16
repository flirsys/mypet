<?php
  $bdFlashOk = $_SESSION['flash_ok'] ?? null;
  $bdFlashErr = $_SESSION['flash_err'] ?? null;
  unset($_SESSION['flash_ok'], $_SESSION['flash_err']);
  $okMsg = !empty($success) ? $success : $bdFlashOk;
  $errMsg = !empty($error) ? $error : $bdFlashErr;
?>
<div class="ttl lgreen mrg_ttl mt10"><div class="tr"><div class="tc">Постройка клуба</div></div></div>

<?php if ($core->isBanned()): ?>
  <?=$core->renderBanNotice()?>
<?php endif; ?>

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

<?php $bPct = (int)round(($b['level'] / max(1, $b['max'])) * 100); ?>
<div class="msg mrg_msg1 mt10 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="ui_row">
      <div class="ui_row_ico">
        <img src="/view/image/item/<?=$b['img']?>" alt="">
      </div>
      <div class="ui_row_body">
        <div class="ui_row_title green_dark">
          <span><?=\core\Security::escape($b['name'])?></span>
          <span class="lvl_badge <?=$b['level'] >= $b['max'] ? 'green' : ''?>"><?=(int)$b['level']?> / <?=(int)$b['max']?></span>
        </div>
        <div class="ui_row_sub"><?=\core\Security::escape($b['desc'])?></div>
        <div class="prg pdark blue mt2">
          <div class="end"><div class="rate" style="width:<?=$bPct?>%;"><div class="rr"><div class="rl"></div></div></div></div>
        </div>
      </div>
      <div class="ui_row_act">
        <?php if ($canUpgrade && $b['level'] < $b['max']): ?>
          <form method="POST" action="/build_upgrade?club_id=<?=(int)$club['id']?>" class="inline_form">
            <?=\core\Security::csrfField()?>
            <input type="hidden" name="club_id" value="<?=(int)$club['id']?>">
            <input type="hidden" name="type" value="<?=(int)$b['id']?>">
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

<div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
  <?php if (!empty($isClubMember)): ?>
    <div class="mbtn"><div class="mb_r"><div class="mb_c">
      <a href="/club_budget?id=<?=(int)$club['id']?>" class="mb_ttl budget">
        <span>Казна клуба</span>
        <span class="mbtn_meta">
          <img class="price_img" src="/view/image/icons/coin.png" alt=""><?=$core->formatNumber((int)$club['coin'])?>
          <img class="price_img" src="/view/image/icons/heart.png" alt=""><?=$core->formatNumber((int)$club['heart'])?>
        </span>
      </a>
    </div></div></div>
  <?php endif; ?>
  <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/builds?id=<?=(int)$club['id']?>" class="mb_ttl back"><span>Назад к постройкам</span></a></div></div></div>
</div></div></div></div></div></div>
