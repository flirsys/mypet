<?php
  $tId = (int)$thread['id'];
  $isBannedView = $core->isBanned();
  $confirmDelThread = !$isBannedView && $canModerate && isset($_GET['confirm_delete_thread']);
  $confirmDelPostId = !$isBannedView && isset($_GET['confirm_delete_post']) ? (int)$_GET['confirm_delete_post'] : 0;
?>
<div class="ttl lgreen mrg_ttl mt10"><div class="tr"><div class="tc"><?=\core\Security::escape($page_title)?></div></div></div>

<?php if ($canModerate): ?>
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 tab_bar compact_tabs">
      <form method="POST" action="/thread?id=<?=$tId?>&amp;page=<?=(int)$page_num?>" class="inline_form">
        <?=\core\Security::csrfField()?>
        <input type="hidden" name="toggle_pin" value="1">
        <button type="submit" class="forum_inline_btn c_brown3"><?=!empty($thread['is_pinned']) ? 'Открепить' : 'Закрепить'?></button>
      </form>
      <img src="/view/img/ico16-separator.png" width="12" height="12" alt="">
      <form method="POST" action="/thread?id=<?=$tId?>&amp;page=<?=(int)$page_num?>" class="inline_form">
        <?=\core\Security::csrfField()?>
        <input type="hidden" name="toggle_lock" value="1">
        <button type="submit" class="forum_inline_btn c_brown3"><?=!empty($thread['is_closed']) ? 'Открыть' : 'Закрыть'?></button>
      </form>
      <img src="/view/img/ico16-separator.png" width="12" height="12" alt="">
      <a href="/thread?id=<?=$tId?>&amp;page=<?=(int)$page_num?>&amp;confirm_delete_thread=1" class="c_red">Удалить</a>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<?php if ($confirmDelThread): ?>
  <div class="lplate mt5">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
      <div class="orange_dark2 bold mb5">Удалить тему «<?=\core\Security::escape($page_title)?>» вместе со всеми сообщениями?</div>
      <div class="confirm_actions">
        <form method="POST" action="/thread?id=<?=$tId?>&amp;page=<?=(int)$page_num?>" class="inline_form">
          <?=\core\Security::csrfField()?>
          <input type="hidden" name="delete_thread" value="1">
          <button type="submit" class="bbtn_submit compact">
            <span class="bbtn_red"><span class="br"><span class="bc plr5">Да, удалить тему</span></span></span>
          </button>
        </form>
        <a href="/thread?id=<?=$tId?>&amp;page=<?=(int)$page_num?>" class="bbtn"><span class="br"><span class="bc plr5">Отмена</span></span></a>
      </div>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if ($confirmDelPostId > 0): ?>
  <div class="lplate mt5">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
      <div class="orange_dark2 bold mb5">Удалить выбранное сообщение?</div>
      <div class="confirm_actions">
        <form method="POST" action="/thread?id=<?=$tId?>&amp;page=<?=(int)$page_num?>" class="inline_form">
          <?=\core\Security::csrfField()?>
          <input type="hidden" name="delete_post" value="<?=$confirmDelPostId?>">
          <button type="submit" class="bbtn_submit compact">
            <span class="bbtn_red"><span class="br"><span class="bc plr5">Да, удалить</span></span></span>
          </button>
        </form>
        <a href="/thread?id=<?=$tId?>&amp;page=<?=(int)$page_num?>" class="bbtn"><span class="br"><span class="bc plr5">Отмена</span></span></a>
      </div>
    </div></div></div>
  </div>
<?php endif; ?>

<?php if ($error): ?>
  <div class="lplate warning mt5">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4 font_14">
      <?=\core\Security::escape($error)?>
    </div></div></div>
  </div>
<?php endif; ?>

<!-- NATIVE POLL BLOCK -->
<?php if (!empty($poll)): ?>
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 left p5 font_14">
      <div class="bold green_dark mb5">
        <img class="price_img" src="/view/image/icons/vote2.png" alt="">
        <?=\core\Security::escape($poll['question'])?>
      </div>
      <?php if (!$isBannedView): ?>
        <form method="POST" action="/thread?id=<?=$tId?>&amp;page=<?=(int)$page_num?>">
          <?=\core\Security::csrfField()?>
          <input type="hidden" name="vote_poll" value="<?=(int)$poll['id']?>">
      <?php endif; ?>
        <?php foreach ($poll['options'] as $optIdx => $optLabel):
          $cnt = (int)($poll['counts'][$optIdx] ?? 0);
          $pct = $poll['total_votes'] > 0 ? (int)round(($cnt / $poll['total_votes']) * 100) : 0;
          $isPicked = ($poll['user_vote'] !== null && (int)$poll['user_vote'] === $optIdx);
        ?>
          <div class="mb5">
            <label class="font_13">
              <?php if (!$isBannedView): ?>
                <input type="radio" name="option_id" value="<?=(int)$optIdx?>" <?=$isPicked ? 'checked' : ''?>>
              <?php endif; ?>
              <span class="<?=$isPicked ? 'bold c_green' : ''?>"><?=\core\Security::escape($optLabel)?></span>
            </label>
            <span class="fr small c_gray"><?=$cnt?> (<?=$pct?>%)</span>
            <div class="prg pdark blue mt2">
              <div class="end"><div class="rate" style="width:<?=$pct?>%;"><div class="rr"><div class="rl"></div></div></div></div>
            </div>
          </div>
        <?php endforeach; ?>
        <div class="cntr mt5">
          <?php if (!$isBannedView): ?>
            <button type="submit" class="bbtn_submit compact">
              <span class="bbtn"><span class="br"><span class="bc plr5"><?=$poll['user_vote'] !== null ? 'Переголосовать' : 'Голосовать'?></span></span></span>
            </button>
          <?php endif; ?>
          <div class="small c_gray mt3">Всего голосов: <?=(int)$poll['total_votes']?></div>
        </div>
      <?php if (!$isBannedView): ?>
        </form>
      <?php endif; ?>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<!-- EDIT POST FORM -->
<?php if (!empty($editPost)): ?>
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <span class="thread_name">Редактирование сообщения</span><br>
      <form method="POST" action="/thread?id=<?=$tId?>&amp;page=<?=(int)$page_num?>">
        <?=\core\Security::csrfField()?>
        <input type="hidden" name="forum_action" value="edit_post">
        <input type="hidden" name="post_id" value="<?=(int)$editPost['id']?>">
        <textarea name="edit_text" rows="4" class="thread_text" required><?=\core\Security::escape(html_entity_decode($editPost['text'], ENT_QUOTES | ENT_HTML5, 'UTF-8'))?></textarea>
        <div class="form_actions_row">
          <button type="submit" class="bbtn_submit compact">
            <span class="bbtn"><span class="br"><span class="bc plr5">Сохранить</span></span></span>
          </button>
          <a href="/thread?id=<?=$tId?>&amp;page=<?=(int)$page_num?>" class="small c_gray">Отмена</a>
        </div>
      </form>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<!-- POSTS -->
<div class="posts">
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <?php foreach ($posts as $idx => $p):
        $petAva = \core\Races::getSmallAvatar(isset($p['author_pet']) ? (int)$p['author_pet'] : 1);
        $isOnline = \core\Core::isUserOnline([
          'online_time' => $p['author_online_time'] ?? 0,
          'settings'    => $p['author_settings'] ?? null,
        ]);
        $formattedContent = $core->bbcode($p['text']);
        $canEditThis = !$isBannedView && (((int)$p['author_id'] === $myId) || $canModerate);
        $canDelThis = $canEditThis && ((int)$p['id'] !== $firstPostId);
      ?>
        <div class="thread_msg" id="post-<?=(int)$p['id']?>">
          <div class="thread_title">
            <img src="<?=$petAva?>" class="pet_icon mb3" alt="">
            <a href="/view_profile?pet_id=<?=(int)$p['author_id']?>" class="orange_dark2 bold"><?=\core\Security::escape($p['author_name'])?></a><?php if ($isOnline): ?><img class="online_dot_ico" src="/view/image/icons/online.png" alt="Онлайн"><?php endif; ?>
            <?php if (empty($thread['is_closed']) && $canPost): ?>
              <a class="reply_ico_link" href="/thread?id=<?=$tId?>&amp;page=<?=(int)$page_num?>&amp;reply_to=<?=(int)$p['author_id']?>" title="Ответить"><img src="/view/image/icons/forward.png" alt="Ответить"></a>
            <?php endif; ?>
            <span class="post_date nowrap"><?=$core->formatDate((int)$p['created_at'])?></span>
          </div>
          <div class="thread_content">
            <span><?=$formattedContent?></span>
            <div class="small mt3 c_gray ovh">
              <?php if (empty($thread['is_closed']) && $canPost): ?>
                <a class="c_gray" href="/thread?id=<?=$tId?>&amp;page=<?=(int)$page_num?>&amp;quote_post=<?=(int)$p['id']?>">цит.</a>
              <?php endif; ?>
              <?php if ($canEditThis): ?>
                &nbsp;<a class="c_gray" href="/thread?id=<?=$tId?>&amp;page=<?=(int)$page_num?>&amp;edit_post=<?=(int)$p['id']?>">ред.</a>
              <?php endif; ?>
              <?php if ($canDelThis): ?>
                &nbsp;<a class="c_gray" href="/thread?id=<?=$tId?>&amp;page=<?=(int)$page_num?>&amp;confirm_delete_post=<?=(int)$p['id']?>">уд.</a>
              <?php endif; ?>
              <?php if (!$isBannedView): ?>
                <form method="POST" action="/thread?id=<?=$tId?>&amp;page=<?=(int)$page_num?>" class="fr inline_form">
                  <?=\core\Security::csrfField()?>
                  <input type="hidden" name="react_post" value="<?=(int)$p['id']?>">
                  <input type="hidden" name="emoji" value="heart">
                  <button type="submit" class="forum_inline_btn <?=!empty($p['user_liked']) ? 'c_red bold' : 'c_gray'?> tdn" title="Нравится">
                    <img src="/view/image/icons/heart.png" class="price_img" alt=""><?=(int)$p['likes_count'] > 0 ? (int)$p['likes_count'] : ''?>
                  </button>
                </form>
              <?php elseif ((int)$p['likes_count'] > 0): ?>
                <span class="fr c_gray"><img src="/view/image/icons/heart.png" class="price_img" alt=""><?=(int)$p['likes_count']?></span>
              <?php endif; ?>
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
      <?=\core\Core::renderPagination($page_num, $maxPage, '/thread?id=' . $tId)?>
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

<!-- REPLY FORM -->
<?php if (empty($thread['is_closed'])): ?>
  <?php if ($isBannedView): ?>
    <?=$core->renderBanNotice('/thread?id=' . $tId . '&page=' . (int)$page_num)?>
  <?php elseif (!$canPost): ?>
    <div class="msg mrg_msg1 mt10 c_brown4">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 cntr font_14">
        <span class="orange_dark2">Отвечать на форуме можно начиная с 10 уровня</span>
      </div></div></div></div></div>
    </div>
  <?php else: ?>
    <div class="msg mrg_msg1 mt10 c_brown4">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
        <form action="/thread?id=<?=$tId?>&amp;page=<?=(int)$page_num?>" id="thread_message" method="POST">
          <?=\core\Security::csrfField()?>
          <textarea class="thread_text" name="message_text" rows="5" placeholder="Напишите ответ..." required><?=\core\Security::escape($prefill)?></textarea>
          <div class="form_actions_row">
            <button type="submit" class="bbtn_submit compact">
              <span class="bbtn"><span class="br"><span class="bc plr5">Отправить</span></span></span>
            </button>
            <button type="submit" name="preview" value="1" class="btn_link_submit c_brown3 font_13">
              Предпросмотр
            </button>
          </div>
        </form>
      </div></div></div></div></div>
    </div>
  <?php endif; ?>
<?php else: ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 cntr font_14 c_gray">
      Тема закрыта для новых ответов.
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<div class="marea mt10" id="bottom"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
  <?php if (empty($thread['is_closed']) && $canPost): ?>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/bbcodes" class="mb_ttl edit"><span>BB-коды</span></a></div></div></div>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/smiles" class="mb_ttl happy"><span>Смайлы</span></a></div></div></div>
  <?php endif; ?>
  <div class="mbtn"><div class="mb_r"><div class="mb_c">
    <a href="<?=$threadClubId > 0 ? ('/forum?club_id=' . (int)$threadClubId . '&amp;section=' . (int)$threadClubSection) : '/forum?parent_id=' . (int)$thread['category_id']?>" class="mb_ttl back">
      <span><?=$threadClubId > 0 ? 'В форум клуба' : 'Назад к темам'?></span>
    </a>
  </div></div></div>
</div></div></div></div></div></div>
