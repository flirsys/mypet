<?php
  $asgFlashOk = $_SESSION['flash_ok'] ?? null;
  $asgFlashErr = $_SESSION['flash_err'] ?? null;
  unset($_SESSION['flash_ok'], $_SESSION['flash_err']);
  $errText = !empty($error) ? $error : $asgFlashErr;
  $okText = !empty($success) ? $success : $asgFlashOk;
  $confirmKick = isset($_GET['confirm_kick']);
  $targetNameEsc = \core\Security::escape($targetUser['name']);
?>
<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc"><?=$targetNameEsc?>, <?=\core\Security::escape($targetRoleName)?></div>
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

<?php if ($core->isBanned()): ?>
  <?=$core->renderBanNotice()?>
<?php else: ?>
<?php if ($confirmKick): ?>
  <div class="lplate mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
      <div class="orange_dark2 bold mb5">Исключить игрока «<?=$targetNameEsc?>» из клуба?</div>
      <div class="confirm_actions">
        <form method="POST" action="/kick" class="inline_form">
          <?=\core\Security::csrfField()?>
          <input type="hidden" name="user_id" value="<?=(int)$petId?>">
          <button type="submit" class="bbtn_submit compact">
            <span class="bbtn_red"><span class="br"><span class="bc plr5">Да, выгнать</span></span></span>
          </button>
        </form>
        <a href="/assign?pet_id=<?=(int)$petId?>" class="bbtn"><span class="br"><span class="bc plr5">Отмена</span></span></a>
      </div>
    </div></div></div>
  </div>
<?php endif; ?>

<div class="msg mrg_msg1 mt10 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 p10">
    <div class="font_14"><span class="orange_dark2">Изменить звание на:</span></div>
    <div class="hr ib mt7 mb5"></div>

    <?php for ($r = 1; $r <= 6; $r++): ?>
      <?php
        $roleConst = \core\Club::$rankToRole[$r];
        $roleName = \core\Club::$roleNames[$roleConst];
        $roleDesc = \core\Club::$rankDescriptions[$r];
        $isCurrent = ($r === $targetRankId);
      ?>
      <div class="mt5 mb3">
        <?php if ($isCurrent): ?>
          <span class="lvl_badge green">Текущее звание: <?=\core\Security::escape($roleName)?></span>
        <?php else: ?>
          <form method="POST" action="/assign_rank" class="inline_form">
            <?=\core\Security::csrfField()?>
            <input type="hidden" name="user_id" value="<?=(int)$petId?>">
            <input type="hidden" name="rank" value="<?=$r?>">
            <button type="submit" class="bbtn_submit assign_role_btn">
              <span class="bbtn"><span class="br"><span class="bc plr5"><?=\core\Security::escape($roleName)?></span></span></span>
            </button>
          </form>
        <?php endif; ?>
      </div>
      <div class="orange_dark2 font_12"><?=\core\Security::escape($roleDesc)?></div>
      <div class="hr4 mt7 mb5"></div>
    <?php endfor; ?>

    <div class="mt10">
      <a href="/assign?pet_id=<?=(int)$petId?>&amp;confirm_kick=1" class="bbtn_red assign_role_btn">
        <span class="br"><span class="bc plr5">
          <img class="price_img" src="/view/image/icons/error.png" alt=""> Выгнать
        </span></span>
      </a>
    </div>

  </div></div></div></div></div>
</div>
<?php endif; ?>

<div class="marea mt10">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn">
      <div class="mb_r">
        <div class="mb_c">
          <a href="/view_profile?pet_id=<?=(int)$petId?>" class="mb_ttl back"><span>Назад к игроку</span></a>
        </div>
      </div>
    </div>
  </div></div></div></div></div>
</div>
