<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc">Постройки клуба <?=htmlspecialchars($club['name'])?></div>
  </div>
</div>

<?php if ($success): ?>
  <div class="lplate mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3">
      <span class="succes"><?=htmlspecialchars($success)?></span>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if ($error): ?>
  <div class="lplate mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3">
      <span class="warning"><?=htmlspecialchars($error)?></span>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if (!empty($isClubMember)): ?>
  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 cntr font_13">
      Казна клуба:
      <img class="price_img" src="/view/image/icons/coin.png" alt=""><b><?=$core->formatNumber((int)$club['coin'])?></b>
      &nbsp;&bull;&nbsp;
      <img class="price_img" src="/view/image/icons/heart.png" alt=""><b><?=$core->formatNumber((int)$club['heart'])?></b>
      (<a href="/club_budget?id=<?=(int)$club['id']?>" class="darkgreen_link">пополнить</a>)
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<?php foreach ($builds as $type => $b):
  $bPct = (int)round(($b['level'] / max(1, $b['max'])) * 100);
?>
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="ui_row">
        <a class="ui_row_ico" href="/build?club_id=<?=(int)$club['id']?>&amp;type=<?=$type?>">
          <img src="/view/image/item/<?=$b['img']?>" alt="">
        </a>
        <div class="ui_row_body">
          <div class="ui_row_title">
            <a href="/build?club_id=<?=(int)$club['id']?>&amp;type=<?=$type?>" class="green_dark"><?=htmlspecialchars($b['name'])?></a>
            <span class="orange_dark2 font_12"> (<?=$b['level']?>/<?=$b['max']?>)</span>
          </div>
          <div class="ui_row_sub"><?=htmlspecialchars($b['desc'])?></div>
          <div class="prg pdark blue mt2">
            <div class="end"><div class="rate" style="width:<?=$bPct?>%;"><div class="rr"><div class="rl"></div></div></div></div>
          </div>
        </div>
        <div class="ui_row_act">
          <?php if ($canUpgrade && $b['level'] < $b['max']): ?>
            <a href="/builds?id=<?=(int)$club['id']?>&amp;upgrade=<?=$type?>&amp;csrf=<?=\core\Security::getCsrfToken()?>" class="bbtn">
              <span class="br"><span class="bc">
                <img class="price_img" src="/view/image/icons/coin.png" alt=""><?=$core->formatNumber($b['costCoin'])?>
                <img class="price_img" src="/view/image/icons/heart.png" alt=""><?=$core->formatNumber($b['costHeart'])?>
              </span></span>
            </a>
          <?php elseif ($b['level'] >= $b['max']): ?>
            <span class="c_green bold font_12">Макс.</span>
          <?php endif; ?>
        </div>
      </div>
    </div></div></div></div></div>
  </div>
<?php endforeach; ?>

<div class="msg mrg_msg1 mt5 c_brown3">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_12">
    Дополнительно <?=(int)$club['level']?> уровень клуба даёт
    +<img src="/view/image/icons/heart.png" class="price_img" alt=""><?=$bonuses['level_hearts']?>% к сердечкам
    и +<img src="/view/image/icons/expirience.png" class="price_img" alt=""><?=$bonuses['level_exp']?>% к опыту.
  </div></div></div></div></div>
</div>

<div class="marea mt10">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c">
      <a href="/club?id=<?=(int)$club['id']?>" class="mb_ttl back">Назад в клуб</a>
    </div></div></div>
  </div></div></div></div></div>
</div>
