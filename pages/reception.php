<?php
  $recFlashOk = $_SESSION['flash_ok'] ?? null;
  $recFlashErr = $_SESSION['flash_err'] ?? null;
  unset($_SESSION['flash_ok'], $_SESSION['flash_err']);
  $errText = !empty($error) ? $error : $recFlashErr;
?>
<div class="ttl lgreen mrg_ttl mt10"><div class="tr"><div class="tc">Желающие вступить в клуб</div></div></div>

<?php if ($core->isBanned()): ?>
  <?=$core->renderBanNotice()?>
<?php endif; ?>

<?php if (!empty($errText)): ?>
  <div class="lplate warning mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
      <?=\core\Security::escape($errText)?>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if (!empty($recFlashOk)): ?>
  <div class="lplate succes mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
      <?=\core\Security::escape($recFlashOk)?>
    </div></div></div>
  </div>
<?php endif; ?>

<div class="msg mrg_msg1 mt10 c_brown3">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <?php if (empty($requests)): ?>
      <div class="p5 c_gray font_13">Заявок в ваш клуб пока нет.</div>
    <?php else: ?>
      <?php foreach ($requests as $idx => $r): ?>
        <div class="ui_row pt3 pb3">
          <div class="ui_row_body">
            <div class="ui_row_title">
              <a href="/view_profile?pet_id=<?=(int)$r['user_id']?>" class="orange_dark2"><?=\core\Security::escape($r['name'])?></a>
            </div>
            <div class="ui_row_sub">Уровень: <b><?=(int)$r['level']?></b></div>
          </div>
          <?php if (!$core->isBanned()): ?>
            <div class="ui_row_act" style="flex-direction: row; gap: 6px;">
              <form method="POST" action="/reception?id=<?=(int)$club['id']?>" class="inline_form">
                <?=\core\Security::csrfField()?>
                <input type="hidden" name="accept_user" value="<?=(int)$r['user_id']?>">
                <button type="submit" class="bbtn_submit compact">
                  <span class="bbtn"><span class="br"><span class="bc">Принять</span></span></span>
                </button>
              </form>
              <form method="POST" action="/reception?id=<?=(int)$club['id']?>" class="inline_form">
                <?=\core\Security::csrfField()?>
                <input type="hidden" name="reject_user" value="<?=(int)$r['user_id']?>">
                <button type="submit" class="bbtn_submit compact">
                  <span class="bbtn_red"><span class="br"><span class="bc">Отклонить</span></span></span>
                </button>
              </form>
            </div>
          <?php endif; ?>
        </div>
        <?php if ($idx < count($requests) - 1): ?><div class="hr4"></div><?php endif; ?>
      <?php endforeach; ?>
    <?php endif; ?>
  </div></div></div></div></div>
</div>

<div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
  <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/online?club=true&amp;club_back=<?=(int)$club['id']?>" class="mb_ttl search"><span>Набор игроков</span></a></div></div></div>
  <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/club?id=<?=(int)$club['id']?>" class="mb_ttl back"><span>Назад в клуб</span></a></div></div></div>
</div></div></div></div></div></div>
