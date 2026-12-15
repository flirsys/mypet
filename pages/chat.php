<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc"><?=$isClubChat ? 'Чат клуба &laquo;' . htmlspecialchars($club['name']) . '&raquo;' : 'Игровой чат'?></div>
  </div>
</div>

<?php if (!empty($error)): ?>
  <div class="msg mlr5 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 cntr warning font_13 p5">
      <?=htmlspecialchars($error)?>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<div class="msg mlr5 mt10 c_brown4">
  <div class="wr_bg">
    <div class="wr_c1">
      <div class="wr_c2">
        <div class="wr_c3">
          <div class="wr_c4 left p10">
            <?php if ((int)$core->user['ban_time'] > time()): ?>
              <div class="center mb5 c_red">
                <span class="orange_dark2 font_13">Вы заблокированы до <?=$core->formatDate((int)$core->user['ban_time'])?></span>
                <div class="hr" style="margin: 5px 0;"></div>
                <a class="large darkgreen_link" href="<?=$chatBaseUrl?>">Обновить</a><br><br>
              </div>
            <?php elseif ($canPost): ?>
              <form class="mb5" action="<?=$chatBaseUrl?><?=$to_user ? ($isClubChat ? '&amp;to=' : '?to=') . (int)$to_user['id'] : ''?>" method="POST">
                <?=\core\Security::csrfField()?>
                <input type="text" class="send_message" value="<?=$to_user ? htmlspecialchars($to_user['name']) . ', ' : ''?>" name="message_text" autocomplete="off">
                <input type="hidden" name="page" value="1">
                <input type="hidden" name="club_id" value="<?=$clubId?>">
                <div class="bbtn_sm">
                  <div class="br">
                    <input type="submit" value="Отправить">
                  </div>
                </div>
                <a class="refresh_link small" href="<?=$chatBaseUrl?>">Обновить</a>
              </form>
            <?php else: ?>
              <div class="center mb5 c_red">
                <span class="orange_dark2 font_13">Вы сможете писать в чат начиная с 13 уровня</span>
                <div class="hr" style="margin: 5px 0;"></div>
                <a class="large darkgreen_link" href="<?=$chatBaseUrl?>">Обновить</a><br><br>
              </div>
            <?php endif; ?>

            <div class="posts mb5">
              <?php
                $ignoredList = \core\Ignore::getIgnoredIds($id);
                $messagesList = $chat->getMessages($page_num, 14, $clubId);
                if (empty($messagesList)):
              ?>
                <div class="cntr c_gray font_13 p5">Сообщений пока нет</div>
              <?php else: ?>
                <?php foreach ($messagesList as $m):
                  $u_id = (int)$m['from'];
                  if (!$isClubChat && in_array($u_id, $ignoredList, true)) {
                    continue;
                  }
                  $u_name = $u_id === 0 ? 'Система' : ($m['user_name'] ?? 'Удален');
                  $u_pet = $u_id === 0 ? 1 : ((int)($m['user_pet'] ?? 1) ?: 1);
                  $u_online = (int)($m['user_online_time'] ?? 0);
                  $replyHref = $isClubChat ? "/chat?id={$clubId}&amp;to={$u_id}" : "/chat?to={$u_id}";
                ?>
                  <div class="mb5">
                    <div class="post_chat">
                      <a href="/profile?id=<?=$u_id?>" class="pet_name">
                        <img src="/view/image/avatar_s<?=$u_pet?>.png" class="pet_icon" alt="">
                        <?=htmlspecialchars($u_name)?>
                      </a>
                      <?php if ($u_id > 0 && (time() - $u_online) < 150): ?>
                        <img class="price_img" src="/view/image/icons/online.png" alt="">
                      <?php endif; ?>
                      <?php if ($u_id > 0): ?>
                        <a class="c_blue3" href="<?=$replyHref?>">(»)</a><span class="c_blue3">:</span>
                      <?php else: ?>
                        <span class="c_blue3">:</span>
                      <?php endif; ?>
                      <span class="<?=$m['for'] == -1 ? 'c_blue3' : ''?> <?=$m['for'] == $id ? 'pet_msg_violet' : 'pet_msg'?>">
                        <?=$m['for'] == -1 ? $core->BB($m['text']) : $core->smiles($m['text'])?>
                      </span>
                      <span class="small c_gray fr pt1">
                        <?=$core->formatDate((int)$m['time'])?>
                      </span>
                    </div>
                  </div>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php if ($maxpage > 1): ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <?=$core::renderPagination($page_num, $maxpage, $chatBaseUrl)?>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<div class="msg mlr5 mt10 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <a class="c_gray" href="/smiles">Смайлики</a>
    <?php if (!$isClubChat): ?>
      <br><a class="darkgreen_link" href="/rules">правила чата</a>
    <?php endif; ?>
  </div></div></div></div></div>
</div>

<?php if ($isClubChat): ?>
  <div class="marea mt10">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="mbtn"><div class="mb_r"><div class="mb_c">
        <a href="/club?id=<?=$clubId?>" class="mb_ttl back">Назад в клуб</a>
      </div></div></div>
    </div></div></div></div></div>
  </div>
<?php endif; ?>
