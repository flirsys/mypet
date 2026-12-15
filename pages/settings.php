<?php
  $setFlashOk = $_SESSION['flash_ok'] ?? null;
  $setFlashErr = $_SESSION['flash_err'] ?? null;
  unset($_SESSION['flash_ok'], $_SESSION['flash_err']);
  $confirmLogout = isset($_GET['confirm_logout']);
  $isUnsavedAcc = $core->isTemporaryAccount() || ((string)($core->user['pass'] ?? '') === '');
  $curNameEsc = \core\Security::escape($core->user['name']);
  $inputNameVal = isset($old_name) ? \core\Security::escape($old_name) : $curNameEsc;
?>
<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc"><?=\core\Security::escape($name)?></div>
  </div>
</div>

<?php if ($error != false || !empty($setFlashErr)): ?>
  <div class="lplate warning mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
      <?=\core\Security::escape($error != false ? $error : $setFlashErr)?>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if (!empty($success) || !empty($setFlashOk)): ?>
  <div class="lplate succes mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4 bold">
      <?=\core\Security::escape(!empty($success) ? $success : $setFlashOk)?>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if ($confirmLogout): ?>
  <div class="lplate mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
      <div class="orange_dark2 bold mb5">Выйти из игры?</div>
      <?php if ($isUnsavedAcc): ?>
        <div class="warning bold mb5">
          Внимание! Ваш аккаунт не сохранён — при выходе вы навсегда потеряете питомца!
        </div>
        <div class="mb5">
          <a href="/save" class="bbtn"><span class="br"><span class="bc plr5">Сохранить питомца</span></span></a>
        </div>
      <?php endif; ?>
      <div class="confirm_actions">
        <form action="/settings" method="POST" class="inline_form">
          <?=\core\Security::csrfField()?>
          <input type="hidden" name="action" value="logout">
          <button type="submit" class="bbtn_submit compact">
            <span class="bbtn_red"><span class="br"><span class="bc plr5">Выйти</span></span></span>
          </button>
        </form>
        <a href="/settings" class="bbtn"><span class="br"><span class="bc plr5">Отмена</span></span></a>
      </div>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if ($type == false || (int)$core->user['level'] < 5): ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <a href="/settings_game" class="bbtn mt5 mb10 btn_set">
        <span class="br"><span class="bc center">Настройки игры</span></span>
      </a>
      <br>
      <?php if ($isUnsavedAcc): ?>
        <a href="/save" class="bbtn mt5 mb10 btn_set">
          <span class="br"><span class="bc center">Сохранить питомца</span></span>
        </a>
        <br>
      <?php endif; ?>
      <?php if ((int)$core->user['level'] >= 5): ?>
        <a href="/settings?change_name" class="bbtn mt5 mb10 btn_set">
          <span class="br"><span class="bc center">Изменить имя</span></span>
        </a>
        <br>
        <a href="/settings?change_pw" class="bbtn mt5 mb10 btn_set">
          <span class="br"><span class="bc center">Изменить пароль</span></span>
        </a>
        <br>
      <?php endif; ?>
      <a href="/settings?confirm_logout=1" class="bbtn_red mt5 mb5 btn_set">
        <span class="br"><span class="bc center">Выйти из игры</span></span>
      </a>
    </div></div></div></div></div>
  </div>
  <div class="marea mt10">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="mbtn"><div class="mb_r"><div class="mb_c">
        <a href="/" class="mb_ttl back"><span>Назад</span></a>
      </div></div></div>
    </div></div></div></div></div>
  </div>
<?php elseif ($type === 'change_name' && (int)$core->user['level'] >= 5): ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <form action="/settings?change_name" method="POST">
        <?=\core\Security::csrfField()?>
        <div class="mb3">
          Текущее: <b><?=$curNameEsc?></b>
          <div class="mt5">Введите новое имя:</div>
        </div>
        <input class="login_input mb5" type="text" name="name" value="<?=$inputNameVal?>">
        <div class="mt5">
          <button type="submit" class="bbtn_submit">
            <span class="bbtn"><span class="br"><span class="bc plr5">Изменить за <img src="/view/image/icons/coin.png" class="price_img" alt="">1000</span></span></span>
          </button>
        </div>
      </form>
    </div></div></div></div></div>
  </div>
  <div class="marea mt10">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="mbtn"><div class="mb_r"><div class="mb_c">
        <a href="/settings" class="mb_ttl back"><span>Назад в настройки</span></a>
      </div></div></div>
    </div></div></div></div></div>
  </div>
<?php elseif ($type === 'change_pw' && (int)$core->user['level'] >= 5): ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <form action="/settings?change_pw" method="POST">
        <?=\core\Security::csrfField()?>
        <div class="mb5">Введите новый пароль:</div>
        <input class="login_input" type="password" name="pw" value="">
        <div class="mt10">
          <button type="submit" class="bbtn_submit">
            <span class="bbtn"><span class="br"><span class="bc plr5">Изменить</span></span></span>
          </button>
        </div>
      </form>
    </div></div></div></div></div>
  </div>
  <div class="marea mt10">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="mbtn"><div class="mb_r"><div class="mb_c">
        <a href="/settings" class="mb_ttl back"><span>Назад в настройки</span></a>
      </div></div></div>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<div class="msg mrg_msg1 mt10 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    ID вашего аккаунта: <?=(int)$core->user['id']?>
  </div></div></div></div></div>
</div>
