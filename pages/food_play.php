<?php
  $fpBackUrl = $_my ? '/profile' : ('/view_profile?pet_id=' . (int)$user['id']);
?>
<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc">Еда и игры</div>
  </div>
</div>

<div class="msg mrg_msg1 mt10 mb10 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 tab_bar">
    <a class="online_link<?=$type === 'food' ? '1' : '0'?>" href="<?=$dop_href?>type=food">Еда</a>
    <img src="/view/img/ico16-separator.png" width="16" height="16" alt="|">
    <a class="online_link<?=$type === 'play' ? '1' : '0'?>" href="<?=$dop_href?>type=play">Игры</a>
  </div></div></div></div></div>
</div>

<div class="msg mrg_msg1 mt5 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="food_play_grid">
      <?php
        $beauty = 0;
        for ($i = 1; $i <= (int)$my_; $i++):
          if (!isset($list[$i])) continue;
          $beauty += (int)($type === 'food' ? $core->getFoodStats($i) : $core->getPlayStats($i))['beauty'];
      ?>
        <div class="food_play_card" title="<?=\core\Security::escape($list[$i]['ru_name'] ?? $list[$i]['ru'] ?? '')?>">
          <img src="/view/image/item/<?=$list[$i]['name']?>.png" width="48" height="48" alt="<?=\core\Security::escape($list[$i]['ru_name'] ?? '')?>">
        </div>
      <?php endfor; ?>
    </div>
  </div></div></div></div></div>
</div>

<div class="msg mrg_msg1 mt10 mb10 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    Всего: +<img class="price_img" src="/view/image/icons/beauty.png" alt=""><b><?=$beauty?></b> красоты
  </div></div></div></div></div>
</div>

<div class="marea mt10">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c">
      <a href="<?=$fpBackUrl?>" class="mb_ttl back"><span>Назад</span></a>
    </div></div></div>
  </div></div></div></div></div>
</div>
