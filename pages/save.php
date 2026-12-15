<?php
  $saveFlashErr = $_SESSION['flash_err'] ?? null;
  unset($_SESSION['flash_err']);
  $errText = isset($error) && $error ? $error : $saveFlashErr;
  $saveNameVal = \core\Security::escape($old_name ?? $_POST['name'] ?? '');
  $saveEmailVal = \core\Security::escape($old_email ?? $_POST['email'] ?? '');
?>
<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc">Сохранение</div>
  </div>
</div>

<div class="msg mrg_msg1 mt10 c_brown3">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 small">
    За сохранение вы получите <span><img class="price_img" src="/view/image/icons/coin.png" alt="">15</span> монет!
  </div></div></div></div></div>
</div>

<?php if (!empty($errText)): ?>
  <div class="lplate warning mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
      <?=\core\Security::escape($errText)?>
    </div></div></div>
  </div>
<?php endif; ?>

<div class="msg mrg_msg1 mt10 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_14">
    <form action="/save" method="POST">
      <?=\core\Security::csrfField()?>
      <div class="mb3">Имя</div>
      <input class="login_input mb10" type="text" name="name" value="<?=$saveNameVal?>">
      <br>
      <div class="mb3">Пароль</div>
      <input class="login_input mb10" type="password" name="password" value="">
      <br>
      <div class="mb3">E-mail</div>
      <input class="login_input mb10" type="text" name="email" value="<?=$saveEmailVal?>">
      <br>
      <div class="mb3 font_13">
        Введите <span class="text_red">правильный</span> e-mail, иначе вы не сможете восстановить вашего питомца!
      </div>
      <div class="mt5">
        <button type="submit" class="bbtn_submit compact">
          <span class="bbtn"><span class="br"><span class="bc plr5">Сохранить</span></span></span>
        </button>
      </div>
    </form>
  </div></div></div></div></div>
</div>

<div class="marea mt10">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c">
      <a href="/" class="mb_ttl back"><span>Назад</span></a>
    </div></div></div>
  </div></div></div></div></div>
</div>
