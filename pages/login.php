<?php
  $loginVal = \core\Security::escape($old_name ?? $_POST['name'] ?? '');
?>
<div class="ovh" style="padding-top: 1px;"></div>

<div class="msg mrg_msg1 mt10 c_brown4">
  <div class="wr_bg">
    <div class="wr_c1">
      <div class="wr_c2">
        <div class="wr_c3">
          <div class="wr_c4 font_14">
            <img src="/view/image/welcome.png" alt="Мой питомец"><br>
            <div class="mb10">
              <div class="mt7 mb10">
                <a href="/start" class="bbtn" style="width: 140px">
                  <span class="br">
                    <span class="bc">Начать игру</span>
                  </span>
                </a>
              </div>
              Привет! Я твой питомец, люби и ухаживай за мной, и я отплачу тебе любовью, преданностью и победами на выставках!
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="msg mrg_msg1 mt5 c_brown4">
  <div class="wr_bg">
    <div class="wr_c1">
      <div class="wr_c2">
        <div class="wr_c3">
          <div class="wr_c4 font_14">
            <form action="/" method="POST">
              <?=\core\Security::csrfField()?>
              <div class="mb3">Имя</div>
              <input class="login_input mb10" type="text" name="name" value="<?=$loginVal?>"><br>
              <div class="mb3">Пароль</div>
              <input class="login_input mb10" type="password" name="password"><br>
              <?php if (!empty($error)): ?><div class="warning mt5 mb5"><?=\core\Security::escape($error)?></div><?php endif; ?>
              <div class="mt3 mb10">
                <button type="submit" class="bbtn_submit compact">
                  <span class="bbtn"><span class="br"><span class="bc plr5">Войти</span></span></span>
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
