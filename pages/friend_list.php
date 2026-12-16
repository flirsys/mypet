<?php
  $flFlashOk = $_SESSION['flash_ok'] ?? null;
  $flFlashErr = $_SESSION['flash_err'] ?? null;
  unset($_SESSION['flash_ok'], $_SESSION['flash_err']);
  $errText = !empty($error) ? $error : $flFlashErr;
  $okText = !empty($success) ? $success : $flFlashOk;
?>
<div class="ttl lgreen mrg_ttl mt10"><div class="tr"><div class="tc">Друзья</div></div></div>

<?php if ($core->isBanned()): ?>
  <?=$core->renderBanNotice()?>
<?php endif; ?>

<?php if (!empty($errText)): ?>
  <div class="lplate warning mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4 font_14">
      <?=\core\Security::escape($errText)?>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if (!empty($okText)): ?>
  <div class="lplate succes mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4 font_14">
      <?=\core\Security::escape($okText)?>
    </div></div></div>
  </div>
<?php endif; ?>

<div class="msg mrg_msg1 mt10 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <?php if (empty($friends)): ?>
      <div class="marea_empty">Ваш список друзей пуст</div>
    <?php else: ?>
      <?php foreach ($friends as $idx => $f):
        $petAva = \core\Races::getSmallAvatar(isset($f['pet']) ? (int)$f['pet'] : 1);
        $isOnline = \core\Core::isUserOnline($f);
        $fId = (int)$f['friend_id'];
      ?>
        <?php if ($idx > 0): ?><div class="hr mar4tb"></div><?php endif; ?>
        <div class="ui_row">
          <div class="ui_row_body">
            <div class="ui_row_title">
              <img class="price_img" src="<?=$petAva?>" alt="">
              <a href="/view_profile?pet_id=<?=$fId?>" class="online_pet"><?=\core\Security::escape($f['name'])?></a>
              <?php if ($isOnline): ?><img class="price_img" src="/view/image/icons/online.png" alt=""><?php endif; ?>
            </div>
            <?php if (!empty($f['level'])): ?>
              <div class="ui_row_sub">Уровень <?=(int)$f['level']?></div>
            <?php endif; ?>
          </div>
          <?php if (!$core->isBanned()): ?>
            <div class="ui_row_act">
              <div class="nowrap">
                <a href="/send?id=<?=$fId?>" class="darkgreen_link font_12 mr5"><img src="/view/image/icons/post.png" class="price_img" alt="">Написать</a>
                <form method="POST" action="/friend_list" class="inline_form">
                  <?=\core\Security::csrfField()?>
                  <input type="hidden" name="del_id" value="<?=$fId?>">
                  <button type="submit" class="btn_link_submit tdn link_gray" title="Убрать из друзей">
                    <img src="/view/image/icons/error.png" class="price_img" alt="Убрать">
                  </button>
                </form>
              </div>
            </div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div></div></div></div></div>
</div>

<?php if (!$core->isBanned()): ?>
<div class="msg mrg_msg1 mt5 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <form action="/friend_list" method="POST">
      <?=\core\Security::csrfField()?>
      <div class="mb3 font_14">Введите имя игрока</div>
      <input type="text" class="login_input" name="friend_name" value="<?=\core\Security::escape($old_name ?? '')?>" required>
      <div class="cntr pt5">
        <button type="submit" class="bbtn_submit compact">
          <span class="bbtn"><span class="br"><span class="bc plr5">Добавить</span></span></span>
        </button>
      </div>
    </form>
  </div></div></div></div></div>
</div>
<?php endif; ?>

<div class="msg mrg_msg1 mt5 c_brown3">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    Это список ваших друзей, чтобы вам было удобнее отправлять им сообщения.
  </div></div></div></div></div>
</div>

<div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
  <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/messages" class="mb_ttl back"><span>Почта</span></a></div></div></div>
</div></div></div></div></div></div>
