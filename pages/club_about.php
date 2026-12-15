<div class="ttl lgreen mrg_ttl mt10"><div class="tr"><div class="tc">Редактировать информацию</div></div></div>

<?php if (!empty($error)): ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 warning cntr p5 font_14">
      <?=htmlspecialchars($error)?>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<div class="msg mrg_msg1 mt10 c_brown4">
	<div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_14">
		<form action="/club_about_action?id=<?=$club['id']?>" method="POST">
			О клубе<br>
			<textarea id="about" name="about" rows="3" class="thread_text"><?=htmlspecialchars($club['about'] ?? '')?></textarea><br>
			<span class="gray_color font_12">Не более 100 символов</span><br>
			<div class="bbtn_sm mt5"><div class="br">
					<input type="submit" value="Сохранить">
			</div></div>
		</form>
	</div></div></div></div></div>
</div>

<div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
	<div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/club_settings?id=<?=$club['id']?>" class="mb_ttl back">Назад в настройки клуба</a></div></div></div>
</div></div></div></div></div></div>
