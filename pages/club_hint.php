<div class="ttl lgreen mrg_ttl mt10"><div class="tr"><div class="tc">Создать объявление</div></div></div>

<?php if (!empty($error)): ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 warning cntr p5 font_14">
      <?=htmlspecialchars($error)?>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<div class="msg mrg_msg1 mt10 c_brown4">
	<div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
		<form action="/club_hint_add?id=<?=$club['id']?>" method="POST">
			<span class="orange_dark2">Текст объявления</span><br>
			<textarea name="text" class="thread_text" rows="4"><?=htmlspecialchars($club['hint'] ?? '')?></textarea><br>
			<div class="bbtn_sm mt5"><div class="br">
				<input type="submit" value="Создать">
			</div></div>
		</form>
	</div></div></div></div></div>
</div>
<div class="msg mrg_msg1 mt10 c_brown4">
	<div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_14">
		Писать объявления могут директор, зам. директора и кураторы	</div></div></div></div></div>
</div>

	<div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
		<div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/club?id=<?=$club['id']?>" class="mb_ttl back">Назад в клуб</a></div></div></div>
	</div></div></div></div></div></div>
