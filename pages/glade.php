<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc">Поляна</div>
  </div>
</div>

<?php if (!empty($gladeError)): ?>
  <div class="lplate warning mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4 font_14">
      <?=\core\Security::escape($gladeError)?>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if (!empty($gladeResult)): ?>
  <div class="lplate mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4 font_14">
      <?php if ($gladeResult['found']): ?>
        <span class="c_green bold">Найдено семя:</span>
        <img class="price_img" src="<?=$gladeResult['seed']['img']?>" alt="">
        <b><?=\core\Security::escape($gladeResult['seed']['name'])?></b>!
      <?php else: ?>
        <span class="c_orange4">На этот раз семян не нашлось. Попробуйте ещё!</span>
      <?php endif; ?>
      <div class="small c_gray mt3">
        Получено: <img class="price_img" src="/view/image/icons/expirience.png" alt="">+<?=(int)$gladeResult['exp']?> опыта
      </div>
    </div></div></div>
  </div>
<?php endif; ?>

<div class="msg mrg_msg2 mt32">
  <div class="wr_bg">
    <div class="wr_c3 m-3">
      <div class="wr_c4 c_brown3">
        <div class="ttl mmt">
          <div class="tr">
            <div class="tc">
              Территория: <span><?=\core\Security::escape($territory['name'])?></span>
            </div>
          </div>
        </div>
        <div class="mt10 mb10">
          <img src="/view/image/glade/<?=$territory['img']?>" alt="<?=\core\Security::escape($territory['name'])?>">
        </div>
        Шанс найти семена: <b><?=\core\Security::escape($territory['chance_label'])?></b><br>
        Бонус искателя: <b><?=(int)$seekerBonus?>%</b><br>

        <?php if ($cooldownLeft > 0): ?>
          <?php
            $cdMin = (int)floor($cooldownLeft / 60);
            $cdSec = $cooldownLeft % 60;
          ?>
          <div class="c_orange4 mt10 mb5 font_14">
            Питомец устал копать.<br>
            Восстановление через: <b><?=$cdMin?>м <?=$cdSec?>с</b>
          </div>
          <a href="/glade?restore=1" class="bbtn mt5 mb5">
            <span class="br"><span class="bc">Восстановить за <img class="price_img" src="/view/image/icons/coin.png" alt="">2</span></span>
          </a>
        <?php else: ?>
          <div class="cntr mt5">
            <a href="/glade?dig=1" class="bbtn mt5 mb5">
              <span class="br">
                <span class="bc">
                  Копать за <img class="price_img" src="/view/image/icons/heart.png" alt=""><?=(int)$territory['cost']?>
                </span>
              </span>
            </a>
            <div class="c_orange4 mb5">
              Осталось попыток: <b><?=(int)$attemptsLeft?></b>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<div class="msg mrg_msg1 mt10 c_brown3 td_un">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    Исследуйте территории и находите семена для <a href="/garden">зимнего сада</a>.
    <a href="/train">Навык Ловкость</a> улучшает поиск семян.
  </div></div></div></div></div>
</div>

<div class="marea mt10">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/garden" class="mb_ttl garden"><span>Зимний сад</span></a></div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/" class="mb_ttl back"><span>Назад</span></a></div></div></div>
  </div></div></div></div></div>
</div>
