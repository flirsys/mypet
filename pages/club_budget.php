<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc"><span class="green_dark">Клуб <?=\core\Security::escape($club['name'])?></span></div>
  </div>
</div>

<?php if (!empty($success)): ?>
  <div class="lplate succes mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4 font_14">
      <?=\core\Security::escape($success)?>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
  <div class="lplate warning mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4 font_14">
      <?=\core\Security::escape($error)?>
    </div></div></div>
  </div>
<?php endif; ?>

<div class="msg mrg_msg1 mt10 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="cntr">
      <div class="mt5 mb10 font_14">
        <img class="price_img" src="/view/img/icons/pggybank.png" alt="">
        <span class="orange_dark2">
          Казна клуба:
          <img class="price_img" src="/view/image/icons/coin.png" alt=""><?=$core->formatNumber((int)$club['coin'])?>
          <img class="price_img" src="/view/image/icons/heart.png" alt=""><?=$core->formatNumber((int)$club['heart'])?>
        </span>
      </div>
      <?php if ($core->isBanned()): ?>
        <?=$core->renderBanNotice()?>
      <?php else: ?>
        <form class="pt5" action="/club_budget?id=<?=(int)$club['id']?>" method="POST">
          <?=\core\Security::csrfField()?>
          <div class="budget_input_row">
            <img class="price_img" src="/view/image/icons/coin.png" alt="">
            <input type="number" min="0" class="login_input" name="coin" placeholder="Монеты (у вас: <?=$core->formatNumber((int)$core->user['coin'])?>)">
          </div>
          <div class="budget_input_row">
            <img class="price_img" src="/view/image/icons/heart.png" alt="">
            <input type="number" min="0" class="login_input" name="heart" placeholder="Сердечки (у вас: <?=$core->formatNumber((int)$core->user['heart'])?>)">
          </div>
          <div class="mt10 cntr">
            <button type="submit" class="bbtn_submit compact">
              <span class="bbtn"><span class="br"><span class="bc plr5">Пополнить казну</span></span></span>
            </button>
          </div>
        </form>
      <?php endif; ?>
    </div>
  </div></div></div></div></div>
</div>

<div class="msg mrg_msg1 mt10 c_brown3">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="p3 left font_14">
      Пополняя казну, вы прокачиваете клубный опыт и помогаете руководству улучшать постройки клуба!
    </div>
  </div></div></div></div></div>
</div>

<div class="marea mt10">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c">
      <a href="/club_budget_history?id=<?=(int)$club['id']?>" class="mb_ttl history"><span>Статистика пополнений</span></a>
    </div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c">
      <a href="/club?id=<?=(int)$club['id']?>" class="mb_ttl back"><span>Назад в клуб</span></a>
    </div></div></div>
  </div></div></div></div></div>
</div>
