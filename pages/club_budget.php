<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc"><span class="green_dark">Клуб <?=htmlspecialchars($club['name'])?></span></div>
  </div>
</div>

<?php if ($success): ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg">
      <div class="wr_c1">
        <div class="wr_c2">
          <div class="wr_c3">
            <div class="wr_c4 cntr succes font_14 p5">
              <?=htmlspecialchars($success)?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
<?php endif; ?>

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
          <div class="wr_c4">
            <div class="cntr">
              <div class="mt5 mb10 font_14">
                <img class="price_img" src="/view/img/icons/pggybank.png">
                <span class="orange_dark2">
                  Копилка:
                  <img class="price_img" src="/view/image/icons/coin.png"><?=$core->formatNumber($club['coin'])?>
                  <img class="price_img" src="/view/image/icons/heart.png"><?=$core->formatNumber($club['heart'])?>
                </span>
              </div>
              <form class="pad_5t" action="/club_budget?id=<?=$club['id']?>" method="POST">
                <?=\core\Security::csrfField()?>
                <div class="mt5 mb5" style="padding-right: 18px;">
                  <img class="price_img il" src="/view/image/icons/coin.png">
                  <input type="number" min="0" class="login_input" name="coin" style="text-align: left;" placeholder="Монеты (у вас: <?=$core->user['coin']?>)"><br>
                </div>
                <div class="mt5 mb10" style="padding-right: 18px;">
                  <img class="price_img il" src="/view/image/icons/heart.png">
                  <input type="number" min="0" class="login_input" name="heart" style="text-align: left;" placeholder="Сердечки (у вас: <?=$core->formatNumber($core->user['heart'])?>)"><br>
                </div>
                <div class="mt5 cntr">
                  <div class="bbtn_sm">
                    <div class="br">
                      <input type="submit" value="Пополнить копилку">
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
</div>

<div class="msg mrg_msg1 mt10 c_brown3">
  <div class="wr_bg">
    <div class="wr_c1">
      <div class="wr_c2">
        <div class="wr_c3">
          <div class="wr_c4">
            <div class="p3 left font_14">
              Пополняя копилку, вы прокачиваете клубный опыт и помогаете директору улучшать постройки клуба!
            </div>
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
                  <a href="/club_budget_history?id=<?=$club['id']?>" class="mb_ttl history">Статистика пополнений</a>
                </div>
              </div>
            </div>
            <div class="mbtn">
              <div class="mb_r">
                <div class="mb_c">
                  <a href="/club?id=<?=$club['id']?>" class="mb_ttl back">Назад в клуб</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
