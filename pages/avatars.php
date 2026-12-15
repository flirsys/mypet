<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc">Сменить вид питомца</div>
  </div>
</div>

<?php if (isset($error)): ?>
  <div class="lplate mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3">
      <span class="warning">Вам не хватает <img src="/view/image/icons/coin.png" class="price_img" alt=""><?=$error?> монет</span>
    </div></div></div>
  </div>
<?php endif; ?>

<?php foreach ($copp_ava_list as $ava):
  $isCur = ((int)$core->user['pet'] === (int)$ava['id']);
  $isOwned = array_key_exists($ava['id'], $g_pets);
?>
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="ui_row">
        <div class="ui_row_ico">
          <img src="/view/image/item/avatar<?=(int)$ava['id']?>.png" alt="">
        </div>
        <div class="ui_row_body">
          <div class="ui_row_title c_orange4"><?=htmlspecialchars($ava['name'])?></div>
          <div class="ui_row_sub">
            <?php if ($isCur): ?>
              <span class="c_green bold">Выбран сейчас</span>
            <?php elseif ($isOwned): ?>
              <span class="c_brown3">Открыт в коллекции</span>
            <?php else: ?>
              <span class="c_gray">Доступен к покупке</span>
            <?php endif; ?>
          </div>
        </div>
        <div class="ui_row_act">
          <?php if ($isCur): ?>
            <span class="c_green bold font_12"><img class="price_img" src="/view/image/icons/ok.png" alt=""> Текущий</span>
          <?php elseif ($isOwned): ?>
            <a href="/avatars?page=<?=$page_num?>&amp;set=<?=(int)$ava['id']?>" class="bbtn">
              <span class="br"><span class="bc">Выбрать</span></span>
            </a>
          <?php else: ?>
            <a href="/avatars?page=<?=$page_num?>&amp;buy=<?=(int)$ava['id']?>" class="bbtn">
              <span class="br"><span class="bc">Купить <img src="/view/image/icons/coin.png" class="price_img" alt="">500</span></span>
            </a>
          <?php endif; ?>
        </div>
      </div>
    </div></div></div></div></div>
  </div>
<?php endforeach; ?>

<div class="msg mrg_msg1 mt10 c_brown">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <?=$core::renderPagination($page_num, 2)?>
  </div></div></div></div></div>
</div>

<div class="msg mrg_msg1 mt5 mb10 c_brown3">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_12">
    В любой момент можно сменить вид питомца, выбрав его из купленных, либо открыть новый.
  </div></div></div></div></div>
</div>
