<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc">Создание клуба</div>
  </div>
</div>

<?php if ($error): ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg">
      <div class="wr_c1">
        <div class="wr_c2">
          <div class="wr_c3">
            <div class="wr_c4 cntr warning font_14 p5">
              <?=htmlspecialchars($error)?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
<?php endif; ?>

<div class="msg mrg_msg1 mt10 c_brown4">
  <div class="wr_bg">
    <div class="wr_c1">
      <div class="wr_c2">
        <div class="wr_c3">
          <div class="wr_c4 p10 cntr">
            <div class="orange_dark2 font_14 mb10">
              Стоимость создания клуба: <img class="price_img" src="/view/image/icons/coin.png"> 500 монет.
            </div>

            <form action="/add_club" method="POST">
              <?=\core\Security::csrfField()?>
              <div class="mt5 mb5">
                <label class="bold">Название клуба:</label><br>
                <input type="text" class="login_input mt3" name="name" maxlength="24" required placeholder="Например: Чемпионы" value="<?=htmlspecialchars($_POST['name'] ?? '')?>">
              </div>

              <div class="mt10 mb10">
                <label class="bold">Девиз / Описание:</label><br>
                <textarea class="login_input mt3" name="about" maxlength="255" rows="3" placeholder="Пара слов о клубе..."><?=htmlspecialchars($_POST['about'] ?? '')?></textarea>
              </div>

              <div class="cntr mt10">
                <div class="bbtn_sm">
                  <div class="br">
                    <input type="submit" value="Создать клуб">
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="marea mt10">
  <div class="wr_bg">
    <div class="wr_c1">
      <div class="wr_c2">
        <div class="wr_c3">
          <div class="wr_c4">
            <div class="mbtn">
              <div class="mb_r">
                <div class="mb_c">
                  <a href="/club" class="mb_ttl back">Назад к клубам</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
