<?php
  $quickSmiles = [
    ':)' => 1, ':(' => 2, ';)' => 3, ':d' => 4, ':-)' => 9, ':p' => 10,
    ':-*' => 12, ':mad:' => 14, ':good:' => 15, '8)' => 16, ':shy:' => 18,
    ':cry:' => 20, 'xd' => 21, ':rofl:' => 24, ':angel:' => 25, ':ok:' => 27,
    ':idea:' => 30, ':h:' => 32, ':hb:' => 36, ':clap:' => 41, ':star:' => 79, ':cup:' => 57
  ];
?>
<div class="ttl lgreen mrg_ttl mt10"><div class="tr"><div class="tc"><?=htmlspecialchars($sectionTitle ?? $page_title)?></div></div></div>

<?php if ($isPreview && !empty($thread_text)): ?>
  <div class="posts">
    <div class="msg mrg_msg1 mt5 c_brown4">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
        <div class="thread_msg">
          <div class="thread_title">
            <img src="/view/image/avatar_s<?=($core->user['pet'] ?? 1)?>.png?v=2" class="pet_icon mb3" alt="">
            <a href="/profile" class="orange_dark2"><?=htmlspecialchars($core->user['name'])?></a>
            <span class="post_date nowrap">Предпросмотр</span>
          </div>
          <div class="thread_content">
            <?php if (!empty($thread_name)): ?>
              <div class="bold c_brown3 mb3"><?=htmlspecialchars($thread_name)?></div>
            <?php endif; ?>
            <span><?=$core->bbcode($thread_text)?></span>
          </div>
        </div>
      </div></div></div></div></div>
    </div>
  </div>
<?php endif; ?>

<?php if ($error): ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 warning cntr font_14">
      <?=htmlspecialchars($error)?>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<?php if (!$canCreate): ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 cntr font_14">
      <span class="orange_dark2">Создавать темы на форуме можно начиная с 10 уровня</span><br>
      <span class="small c_gray">Ваш текущий уровень: <?=$core->user['level']?></span>
    </div></div></div></div></div>
  </div>
<?php else: ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <form action="/create_thread" method="POST">
        <?=\core\Security::csrfField()?>
        <input type="hidden" name="forum_id" value="<?=$forum_id?>">
        <?php if (!empty($clubId)): ?><input type="hidden" name="club_id" value="<?=$clubId?>"><?php endif; ?>
        <?php if ($withPoll): ?><input type="hidden" name="vote" value="1"><?php endif; ?>

        <span class="thread_name">Заголовок</span><br>
        <input type="text" class="send_message" name="thread_name" value="<?=htmlspecialchars($thread_name)?>" maxlength="80" required>

        <span class="thread_name">Содержание</span><br>
        <div class="small mb3 c_brown3">
          BB-коды: <b>[b]</b> <i>[i]</i> <u>[u]</u> [quote] [url=...] &middot; <a href="/smiles" class="darkgreen_link td_un">Смайлы</a>
        </div>

        <textarea class="thread_text" name="thread_text" rows="5" required><?=htmlspecialchars($thread_text)?></textarea>

        <?php if ($withPoll): ?>
          <span class="thread_name">Варианты опроса</span><br>
          <?php for ($i = 0; $i < 5; $i++): ?>
            <span class="fl mar5lr">Вариант <?=$i + 1?></span><br>
            <input type="text" class="send_message" name="vote<?=$i + 1?>" value="<?=htmlspecialchars($poll_options[$i] ?? '')?>" maxlength="80">
          <?php endfor; ?>
          <br>
        <?php endif; ?>

        <div class="ovh">
          <div class="ib center" style="margin-left: 41px;">
            <div class="bbtn_sm mt5 fl"><div class="br">
              <input type="submit" value="<?=$withPoll ? 'Создать опрос' : 'Создать топик'?>">
            </div></div>
          </div>
          <div class="mt5 mr10 fr">
            <input type="submit" class="btn_preview" value="&nbsp;" name="preview" title="Предпросмотр">
          </div>
        </div>
      </form>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
  <div class="mbtn"><div class="mb_r"><div class="mb_c">
    <a href="<?=$clubId ? '/forum?club_id=' . $clubId : ($forum_id > 0 ? '/forum?parent_id=' . $forum_id : '/forum')?>" class="mb_ttl back">Назад к топикам</a>
  </div></div></div>
</div></div></div></div></div></div>
