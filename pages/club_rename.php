<div class="ttl lgreen mrg_ttl mt10"><div class="tr"><div class="tc">Переименовать клуб</div></div></div>

<?php if (!empty($error)): ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 warning cntr p5 font_14">
      <?=htmlspecialchars($error)?>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<div class="msg mrg_msg1 mt10 c_brown4">
	<div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
		<form action="/club_rename_action?id=<?=$club['id']?>" method="POST">
			Новое имя клуба:<br>
			<input type="text" name="name" value="<?=htmlspecialchars($club['name'])?>"><br>
			<div class="mt5">
				<div class="bbtn_sm"><div class="br">
					<input type="submit" value="Переименовать">
				</div></div>
			</div>
			<span class="orange_dark2"> за <img class="price_img" src="/view/image/icons/coin.png">1000</span>		</form>
	</div></div></div></div></div>
</div>

<div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
	<div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/club_settings?id=<?=$club['id']?>" class="mb_ttl back">Назад в настройки клуба</a></div></div></div>
</div></div></div></div></div></div>
