<?php
  $quickSmiles = [
    ':)' => 1, ':(' => 2, ';)' => 3, ':d' => 4, ':-)' => 9, ':p' => 10,
    ':-*' => 12, ':mad:' => 14, ':good:' => 15, '8)' => 16, ':shy:' => 18,
    ':cry:' => 20, 'xd' => 21, ':rofl:' => 24, ':angel:' => 25, ':ok:' => 27,
    ':idea:' => 30, ':h:' => 32, ':hb:' => 36, ':clap:' => 41, ':star:' => 79, ':cup:' => 57
  ];
?>
<div class="ttl lgreen mrg_ttl mt10"><div class="tr"><div class="tc"><?=htmlspecialchars($page_title)?></div></div></div>

<?php if ($canModerate): ?>
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 cntr small">
      <form method="POST" action="/thread?id=<?=$thread['id']?>&amp;page=<?=$page_num?>" class="ib">
        <?=\core\Security::csrfField()?>
        <input type="hidden" name="forum_action" value="moderate">
        <button type="submit" name="mod_cmd" value="pin" class="forum_inline_btn c_brown3"><?=!empty($thread['is_pinned']) ? 'Открепить' : 'Закрепить'?></button>
        <span class="plr5">|</span>
        <button type="submit" name="mod_cmd" value="close" class="forum_inline_btn c_brown3"><?=!empty($thread['is_closed']) ? 'Открыть' : 'Закрыть'?></button>
        <span class="plr5">|</span>
        <button type="submit" name="mod_cmd" value="delete" class="forum_inline_btn c_red" onclick="return confirm('Удалить тему целиком?');">Удалить</button>
      </form>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<?php if ($error): ?>
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 cntr warning font_14">
      <?=htmlspecialchars($error)?>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<!-- NATIVE POLL BLOCK -->
<?php if (!empty($poll)): ?>
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 left p5 font_14">
      <div class="bold green_dark mb5">
        <img class="price_img" src="/view/image/icons/vote2.png" alt="">
        <?=htmlspecialchars($poll['question'])?>
      </div>
      <form method="POST" action="/thread?id=<?=$thread['id']?>&amp;page=<?=$page_num?>">
        <?=\core\Security::csrfField()?>
        <input type="hidden" name="forum_action" value="vote">
        <input type="hidden" name="poll_id" value="<?=$poll['id']?>">
        <?php foreach ($poll['options'] as $optIdx => $optLabel):
          $cnt = (int)($poll['counts'][$optIdx] ?? 0);
          $pct = $poll['total_votes'] > 0 ? (int)round(($cnt / $poll['total_votes']) * 100) : 0;
          $isPicked = ($poll['user_vote'] !== null && (int)$poll['user_vote'] === $optIdx);
        ?>
          <div class="mb5">
            <label class="font_13">
              <input type="radio" name="option_index" value="<?=$optIdx?>" <?=$isPicked ? 'checked' : ''?>>
              <span class="<?=$isPicked ? 'bold c_green' : ''?>"><?=htmlspecialchars($optLabel)?></span>
            </label>
            <span class="fr small c_gray"><?=$cnt?> (<?=$pct?>%)</span>
            <div class="prg pdark blue mt2">
              <div class="end"><div class="rate" style="width:<?=$pct?>%;"><div class="rr"><div class="rl"></div></div></div></div>
            </div>
          </div>
        <?php endforeach; ?>
        <div class="cntr mt5">
          <div class="bbtn_sm ib"><div class="br"><input type="submit" value="<?=$poll['user_vote'] !== null ? 'Переголосовать' : 'Голосовать'?>"></div></div>
          <div class="small c_gray mt3">Всего голосов: <?=$poll['total_votes']?></div>
        </div>
      </form>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<!-- EDIT POST FORM -->
<?php if (!empty($editPost)): ?>
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <span class="thread_name">Редактирование сообщения</span><br>
      <form method="POST" action="/thread?id=<?=$thread['id']?>&amp;page=<?=$page_num?>">
        <?=\core\Security::csrfField()?>
        <input type="hidden" name="forum_action" value="edit_post">
        <input type="hidden" name="post_id" value="<?=$editPost['id']?>">
        <textarea name="edit_text" rows="4" class="thread_text" required><?=htmlspecialchars(html_entity_decode($editPost['text'], ENT_QUOTES | ENT_HTML5, 'UTF-8'))?></textarea>
        <div class="bbtn_sm mt5 ib"><div class="br"><input type="submit" value="Сохранить"></div></div>
        <a href="/thread?id=<?=$thread['id']?>&amp;page=<?=$page_num?>" class="small c_gray ml5">Отмена</a>
      </form>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<!-- POSTS (1-TO-1 MPETS.MOBI LAYOUT) -->
<div class="posts">
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <?php foreach ($posts as $idx => $p):
        $petAva = !empty($p['author_pet']) ? (int)$p['author_pet'] : 1;
        $isOnline = (time() - (int)($p['author_online_time'] ?? 0)) < 300;
        $formattedContent = $core->bbcode($p['text']);
        $canEditThis = ((int)$p['author_id'] === $myId) || $canModerate;
        $canDelThis = $canEditThis && ((int)$p['id'] !== $firstPostId);
      ?>
        <div class="thread_msg" id="post-<?=$p['id']?>">
          <div class="thread_title">
            <img src="/view/image/avatar_s<?=$petAva?>.png?v=2" class="pet_icon mb3" alt="">
            <a href="/profile?id=<?=$p['author_id']?>" class="orange_dark2"><?=htmlspecialchars($p['author_name'])?></a><?php if ($isOnline): ?><img class="price_img" src="/view/image/icons/online.png" alt=""><?php endif; ?>
            <?php if (empty($thread['is_closed']) && $canPost): ?>
              <a class="c_blue3" href="/thread?id=<?=$thread['id']?>&amp;page=<?=$page_num?>&amp;reply_to=<?=$p['author_id']?>#thread_message">(»)</a>
            <?php endif; ?>
            <span class="post_date nowrap"><?=$core->formatDate((int)$p['created_at'])?></span>
          </div>
          <div class="thread_content">
            <span><?=$formattedContent?></span>
            <div class="small mt3 c_gray ovh">
              <?php if (empty($thread['is_closed']) && $canPost): ?>
                <a class="c_gray" href="/thread?id=<?=$thread['id']?>&amp;page=<?=$page_num?>&amp;quote_post=<?=$p['id']?>#thread_message">цит.</a>
              <?php endif; ?>
              <?php if ($canEditThis): ?>
                &nbsp;<a class="c_gray" href="/thread?id=<?=$thread['id']?>&amp;page=<?=$page_num?>&amp;edit_post=<?=$p['id']?>">ред.</a>
              <?php endif; ?>
              <?php if ($canDelThis): ?>
                &nbsp;<form method="POST" action="/thread?id=<?=$thread['id']?>&amp;page=<?=$page_num?>" class="ib">
                  <?=\core\Security::csrfField()?>
                  <input type="hidden" name="forum_action" value="delete_post">
                  <input type="hidden" name="post_id" value="<?=$p['id']?>">
                  <button type="submit" class="forum_inline_btn c_gray" onclick="return confirm('Удалить сообщение?');">уд.</button>
                </form>
              <?php endif; ?>
              <form method="POST" action="/thread?id=<?=$thread['id']?>&amp;page=<?=$page_num?>" class="fr">
                <?=\core\Security::csrfField()?>
                <input type="hidden" name="forum_action" value="react">
                <input type="hidden" name="post_id" value="<?=$p['id']?>">
                <button type="submit" class="forum_inline_btn <?=!empty($p['user_liked']) ? 'c_red bold' : 'c_gray'?> tdn" title="Нравится">
                  <img src="/view/image/icons/heart.png" class="price_img" alt=""><?=(int)$p['likes_count'] > 0 ? (int)$p['likes_count'] : ''?>
                </button>
              </form>
            </div>
          </div>
        </div>
        <?php if ($idx < count($posts) - 1): ?>
          <div class="hr4"></div>
        <?php endif; ?>
      <?php endforeach; ?>
    </div></div></div></div></div>
  </div>
</div>

<?php if ($maxPage > 1): ?>
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <?= \core\Core::renderPagination($page_num, $maxPage, '/thread?id=' . $thread['id']) ?>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<?php if ($previewText !== null && $previewText !== ''): ?>
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="thread_msg">
        <div class="thread_title">
          <span class="c_green bold">Предпросмотр</span>
        </div>
        <div class="thread_content"><?=$core->bbcode($previewText)?></div>
      </div>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<!-- REPLY FORM (1-TO-1 MPETS.MOBI) -->
<?php if (empty($thread['is_closed'])): ?>
  <?php if (!$canPost): ?>
    <div class="msg mrg_msg1 mt10 c_brown4">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 cntr font_14">
        <span class="orange_dark2">Отвечать на форуме можно начиная с 10 уровня</span>
      </div></div></div></div></div>
    </div>
  <?php else: ?>
    <div class="msg mrg_msg1 mt10 c_brown4">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 small">
        <a href="javascript:void(0)" class="c_brown3" onclick="insertReplyBB('[b]','[/b]')"><b>Ж</b></a> |
        <a href="javascript:void(0)" class="c_brown3" onclick="insertReplyBB('[i]','[/i]')"><i>К</i></a> |
        <a href="javascript:void(0)" class="c_brown3" onclick="insertReplyBB('[u]','[/u]')"><u>Ч</u></a> |
        <a href="javascript:void(0)" class="c_brown3" onclick="insertReplyBB('[quote]','[/quote]')">Цитата</a> |
        <a href="javascript:void(0)" class="darkgreen_link" onclick="toggleBox('reply_smiles')">Смайлики</a>
        <div id="reply_smiles" class="smile_tray" style="display:none;">
          <?php foreach ($quickSmiles as $code => $sid): ?>
            <a href="javascript:void(0)" onclick="insertReplyBB(' <?=$code?> ','')" title="<?=$code?>"><img src="/view/image/smiles/<?=$sid?>.gif" alt="<?=$code?>"></a>
          <?php endforeach; ?>
        </div>
      </div></div></div></div></div>
    </div>

    <div class="msg mrg_msg1 mt5 c_brown4">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
        <form action="/thread?id=<?=$thread['id']?>&amp;page=<?=$page_num?>" id="thread_message" method="POST">
          <?=\core\Security::csrfField()?>
          <textarea id="reply_textarea" class="thread_text" name="message_text" rows="5" required><?=htmlspecialchars($prefill)?></textarea>
          <div class="ovh">
            <div class="ib center" style="margin-left: 41px;">
              <div class="bbtn_sm mt5 fl"><div class="br">
                <input type="submit" value="Отправить">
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
    function insertReplyBB(open, close) {
      var t = document.getElementById('reply_textarea');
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
<?php else: ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 cntr font_14 c_gray">
      Тема закрыта для новых ответов.
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<div class="marea mt10" id="bottom"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
  <div class="mbtn"><div class="mb_r"><div class="mb_c">
    <a href="<?=$threadClubId > 0 ? ('/forum?club_id=' . $threadClubId . '&amp;section=' . $threadClubSection) : '/forum?parent_id=' . (int)$thread['category_id']?>" class="mb_ttl back">
      <?=$threadClubId > 0 ? 'В форум клуба' : 'Назад к топикам'?>
    </a>
  </div></div></div>
</div></div></div></div></div></div>
