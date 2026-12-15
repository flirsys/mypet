<div class="ttl lgreen mrg_ttl mt10"><div class="tr"><div class="tc">Выбрать герб</div></div></div>

<?php if (!empty($error)): ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 warning cntr p5 font_14">
      <?=htmlspecialchars($error)?>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<div class="msg mrg_msg1 mt10 c_brown3">
	<div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 cntr">
	<?php for ($i = 1; $i <= 5; $i++): ?>
    <a class="nd" href="/gerb?id=<?=$club['id']?>&amp;gerb_id=<?=$i?>"><img class="m3" src="/view/image/item/herb<?=$i?>.png" alt=""></a>
  <?php endfor; ?>
  <br>
  <?php for ($i = 6; $i <= 10; $i++): ?>
    <a class="nd" href="/gerb?id=<?=$club['id']?>&amp;gerb_id=<?=$i?>"><img class="m3" src="/view/image/item/herb<?=$i?>.png" alt=""></a>
  <?php endfor; ?>
  <br>	</div></div></div></div></div>
</div>

<div class="msg mrg_msg1 mt10 c_brown3">
	<div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
	Цена любого герба <img src="/view/image/icons/coin.png" class="price_img">10000 монет	</div></div></div></div></div>
</div>

<div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
	<div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/club_settings?id=<?=$club['id']?>" class="mb_ttl back">Назад в настройки клуба</a></div></div></div>
</div></div></div></div></div></div>
