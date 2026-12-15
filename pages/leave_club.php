<div class="ttl lgreen mrg_ttl mt10"><div class="tr"><div class="tc">Покинуть клуб</div></div></div>

<?php if (!empty($error)): ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 warning cntr p5 font_14">
      <?=htmlspecialchars($error)?>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<div class="msg mrg_msg1 mt10 c_brown4">
	<div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 cntr font_14 p10">
    Вы действительно хотите покинуть клуб «<span class="bold green_dark"><?=htmlspecialchars($club['name'])?></span>»?
    <br><br>
		<form action="/leave_club?id=<?=$club['id']?>" method="POST">
      <input type="hidden" name="confirm" value="1">
			<div class="bbtn_sm ib"><div class="br">
				<input type="submit" value="Да, покинуть клуб">
			</div></div>
		</form>
	</div></div></div></div></div>
</div>

<div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
	<div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/club_settings?id=<?=$club['id']?>" class="mb_ttl back">Отмена (в настройки)</a></div></div></div>
</div></div></div></div></div></div>
