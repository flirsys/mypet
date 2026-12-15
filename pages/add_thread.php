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
          <a href="javascript:void(0)" class="c_brown3" onclick="insertBB('[b]','[/b]')"><b>Ж</b></a> |
          <a href="javascript:void(0)" class="c_brown3" onclick="insertBB('[i]','[/i]')"><i>К</i></a> |
          <a href="javascript:void(0)" class="c_brown3" onclick="insertBB('[u]','[/u]')"><u>Ч</u></a> |
          <a href="javascript:void(0)" class="c_brown3" onclick="insertBB('[quote]','[/quote]')">Цитата</a> |
          <a href="javascript:void(0)" class="c_brown3" onclick="insertBB('[url=https://]','[/url]')">Ссылка</a> |
          <a href="javascript:void(0)" class="darkgreen_link" onclick="toggleBox('add_smiles')">Смайлики</a>
        </div>
        <div id="add_smiles" class="smile_tray" style="display:none;">
          <?php foreach ($quickSmiles as $code => $sid): ?>
            <a href="javascript:void(0)" onclick="insertBB(' <?=$code?> ','')" title="<?=$code?>"><img src="/view/image/smiles/<?=$sid?>.gif" alt="<?=$code?>"></a>
          <?php endforeach; ?>
        </div>

        <textarea id="thread_text_area" class="thread_text" name="thread_text" rows="5" required><?=htmlspecialchars($thread_text)?></textarea>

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

  <script>
  function insertBB(open, close) {
    var t = document.getElementById('thread_text_area');
    if (!t) return;
    var s = t.selectionStart, e = t.selectionEnd, val = t.value;
    t.value = val.substring(0, s) + open + val.substring(s, e) + close + val.substring(e);
    t.focus();
    t.setSelectionRange(s + open.length, e + open.length);
  }
  function toggleBox(id) {
    var el = document.getElementById(id);
    if (el) el.style.display = (el.style.display === 'none') ? '' : 'none';
  }
  </script>
<?php endif; ?>

<div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
  <div class="mbtn"><div class="mb_r"><div class="mb_c">
    <a href="<?=$clubId ? '/forum?club_id=' . $clubId : ($forum_id > 0 ? '/forum?parent_id=' . $forum_id : '/forum')?>" class="mb_ttl back">Назад к топикам</a>
  </div></div></div>
</div></div></div></div></div></div>
