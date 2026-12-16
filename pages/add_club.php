<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc">Создание клуба</div>
  </div>
</div>

<?php if ($core->isBanned()): ?>
  <?=$core->renderBanNotice()?>
<?php else: ?>
  <?php if (!empty($error)): ?>
    <div class="lplate warning mt10">
      <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4 font_14">
        <?=\core\Security::escape($error)?>
      </div></div></div>
    </div>
  <?php endif; ?>

  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 p10 cntr">
      <div class="orange_dark2 font_14 mb10">
        Стоимость создания клуба: <img class="price_img" src="/view/image/icons/coin.png" alt=""> 500 монет.
      </div>

      <form action="/add_club" method="POST">
        <?=\core\Security::csrfField()?>
        <div class="mt5 mb5">
          <label class="bold">Название клуба:</label><br>
          <input type="text" class="login_input mt3" name="name" maxlength="24" required placeholder="Например: Чемпионы" value="<?=\core\Security::escape($old_name ?? $_POST['name'] ?? '')?>">
        </div>

        <div class="mt10 mb10">
          <label class="bold">Девиз / Описание:</label><br>
          <textarea class="login_input mt3" name="about" maxlength="100" rows="3" placeholder="Пара слов о клубе..."><?=\core\Security::escape($_POST['about'] ?? '')?></textarea>
        </div>

        <div class="cntr mt10">
          <button type="submit" class="bbtn_submit compact">
            <span class="bbtn"><span class="br"><span class="bc plr5">Создать клуб</span></span></span>
          </button>
        </div>
      </form>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<div class="marea mt10">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c">
      <a href="/club" class="mb_ttl back"><span>Назад к клубам</span></a>
    </div></div></div>
  </div></div></div></div></div>
</div>
