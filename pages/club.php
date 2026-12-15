<?php if (!empty($club)): ?>

  <?php if (!empty($clubNotice)): ?>
    <div class="msg mrg_msg1 mt10 c_brown4">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 cntr font_14 p5 c_green">
        <?=htmlspecialchars($clubNotice)?>
      </div></div></div></div></div>
    </div>
  <?php endif; ?>

  <!-- CLUB TITLE -->
  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg">
      <div class="wr_c1">
        <div class="wr_c2">
          <div class="wr_c3">
            <div class="wr_c4">
              <div class="club_title cntr">
                <div class="font_15">
                  <span class="green_dark">
                    <?php if (!empty($club['gerb'])):
                      $gerbSafe = max(1, min(10, (int)$club['gerb']));
                    ?>
                      <img class="price_img" src="/view/image/item/herb<?=$gerbSafe?>_mini.png" alt="">
                    <?php endif; ?>
                    Клуб <?=htmlspecialchars($club['name'])?><br>
                    <span class="nowrap">
                      <span class="offset_10"> </span>
                      <?php
                        $stars = min(5, max(1, (int)floor($club['level'] / 10) + 1));
                        for ($s = 1; $s <= 5; $s++) {
                          $starImg = ($s <= $stars) ? 'star2.png' : 'star1.png';
                          echo '<img class="price_img" src="/view/image/icons/' . $starImg . '">';
                        }
                      ?>
                    </span>
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- CLUB ANNOUNCEMENT (MEMBERS ONLY) -->
  <?php if ($isMember && !empty($club['hint'])): ?>
    <div class="msg mrg_msg1 mt10 c_brown4">
      <div class="wr_bg">
        <div class="wr_c1">
          <div class="wr_c2">
            <div class="wr_c3">
              <div class="wr_c4 p10 left font_14">
                <div class="bold green_dark mb3"><img class="price_img" src="/view/image/icons/chat.png"> Объявление:</div>
                <div class="orange_dark2"><?=nl2br(htmlspecialchars($club['hint']))?></div>
                <div class="small c_gray mt5"><?=date('j.n.Y H:i', (int)$club['hint_time'])?></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  <?php endif; ?>

  <!-- CLUB STATS -->
  <div class="msg mrg_msg1 mt10 c_brown3 pet_profile_stat">
    <div class="wr_bg">
      <div class="wr_c1">
        <div class="wr_c2">
          <div class="wr_c3">
            <div class="wr_c4 left">
              <div class="stat_item">
                <span><img class="price_img" src="/view/image/icons/club_about.png"> О клубе:</span>
                <span class="green_dark"><?=htmlspecialchars($club['about'] ?: 'Нет описания')?></span>
              </div>
              <div class="stat_item">
                <span><img class="price_img" src="/view/image/icons/calendar.png"> Основан:</span>
                <span class="green_dark"><?=$core->formatDateY(date('j.n.Y', (int)$club['created_at']), false)?></span>
              </div>
              <div class="stat_item">
                <span><img class="price_img" src="/view/image/icons/level.png"> Уровень клуба:</span>
                <span class="green_dark"><?=$club['level']?></span>
              </div>
              <div class="stat_item">
                <span><img class="price_img" src="/view/image/icons/expirience.png" alt=""> Опыт клуба:</span>
                <span class="green_dark">
                  <?=$core->formatNumber($club['exp'])?> из <?=$core->formatNumber($expNeeded)?> (<?=$expPct?>%)
                </span>
                <div class="prg pdark blue mt3">
                  <div class="end"><div class="rate" style="width:<?=min(100, max(0, (int)$expPct))?>%;"><div class="rr"><div class="rl"></div></div></div></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- BUILDS PREVIEW -->
  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg">
      <div class="wr_c1">
        <div class="wr_c2">
          <div class="wr_c3">
            <div class="wr_c4">
              <a class="build_img_link orange_dark2 font_16 td_no" href="/builds?id=<?=$club['id']?>">
                <?php foreach ($builds as $b): ?>
                  <img class="item_icon mar3b" src="/view/image/item/<?=$b['img']?>">
                <?php endforeach; ?>
                <div class="font_15 mb3 mt5">Постройки: <?=$totalBuildLvl?> уровень</div>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- PUBLIC CLUB FORUM LINK (Guests see "Общее", Members see all accessible sections) -->
  <?php if (!$isMember): ?>
    <div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="mbtn"><div class="mb_r"><div class="mb_c">
        <a href="/forum?club_id=<?=(int)$club['id']?>" class="mb_ttl chat_read"><span>Форум клуба</span><span class="mbtn_meta">Общее</span></a>
      </div></div></div>
    </div></div></div></div></div></div>
  <?php endif; ?>

  <!-- CLUB PRIVATE MENU (MEMBERS ONLY!) -->
  <?php if ($isMember): ?>
    <div class="marea mt10">
      <div class="wr_bg">
        <div class="wr_c1">
          <div class="wr_c2">
            <div class="wr_c3">
              <div class="wr_c4">
                <div class="mbtn">
                  <div class="mb_r">
                    <div class="mb_c">
                      <a href="/club_budget?id=<?=(int)$club['id']?>" class="mb_ttl budget">
                        <span>Копилка</span>
                        <span class="mbtn_meta">
                          <img class="price_img" src="/view/image/icons/coin.png" alt=""><?=$core->formatNumber($club['coin'])?>
                          <img class="price_img" src="/view/image/icons/heart.png" alt=""><?=$core->formatNumber($club['heart'])?>
                        </span>
                      </a>
                    </div>
                  </div>
                </div>
                <div class="mbtn">
                  <div class="mb_r">
                    <div class="mb_c">
                      <a href="/forum?club_id=<?=(int)$club['id']?>" class="mb_ttl chat_read"><span>Форум клуба</span></a>
                    </div>
                  </div>
                </div>
                <div class="mbtn">
                  <div class="mb_r">
                    <div class="mb_c">
                      <a href="/chat?id=<?=(int)$club['id']?>" class="mb_ttl chat_link">
                        <span>Чат клуба</span>
                        <?php if (!empty($hasUnreadClubChat)): ?>
                          <span class="mbtn_meta ready">Новые <img src="/view/img/ico16-plus.png" width="16" height="16" alt="+"></span>
                        <?php endif; ?>
                      </a>
                    </div>
                  </div>
                </div>
                <div class="mbtn">
                  <div class="mb_r">
                    <div class="mb_c">
                      <a href="/collection_changer?back=club" class="mb_ttl exchange"><span>Обмен Коллекциями</span></a>
                    </div>
                  </div>
                </div>
                <?php if ($myRole >= \core\Club::ROLE_CURATOR): ?>
                  <div class="mbtn">
                    <div class="mb_r">
                      <div class="mb_c">
                        <a href="/reception?id=<?=(int)$club['id']?>" class="mb_ttl reception">
                          <span>Набор в клуб</span>
                          <?php if (!empty($pendingRequestsCount)): ?>
                            <span class="mbtn_meta ready"><?=$pendingRequestsCount?> <img src="/view/img/ico16-plus.png" width="16" height="16" alt="+"></span>
                          <?php endif; ?>
                        </a>
                      </div>
                    </div>
                  </div>
                <?php endif; ?>
                <div class="mbtn">
                  <div class="mb_r">
                    <div class="mb_c">
                      <a href="/club_history?id=<?=(int)$club['id']?>" class="mb_ttl history"><span>История клуба</span></a>
                    </div>
                  </div>
                </div>
                <?php if ($myRole >= \core\Club::ROLE_CURATOR): ?>
                  <div class="mbtn">
                    <div class="mb_r">
                      <div class="mb_c">
                        <a href="/club_hint?id=<?=(int)$club['id']?>" class="mb_ttl hint"><span>Объявления</span></a>
                      </div>
                    </div>
                  </div>
                <?php endif; ?>
                <div class="mbtn">
                  <div class="mb_r">
                    <div class="mb_c">
                      <a href="/club_settings?id=<?=(int)$club['id']?>" class="mb_ttl settings"><span>Настройки клуба</span></a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  <?php endif; ?>

  <!-- MEMBERS LIST -->
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg">
      <div class="wr_c1">
        <div class="wr_c2">
          <div class="wr_c3">
            <div class="wr_c4">
              <div class="blub_list_pets">
                <span class="club_desc">Состав клуба (<?=$totalMembers?> из <?=$maxMembers?>)</span><br>
                <?php foreach ($members as $m): ?>
                  <?php
                    $roleClass = ((int)$m['role'] >= \core\Club::ROLE_DEPUTY) ? 'c_green' : 'c_gray5';
                    $roleLabel = \core\Club::$roleNames[(int)$m['role']] ?? 'Участник';
                    $petAva = !empty($m['pet']) ? (int)$m['pet'] : 1;
                    $lastOnline = (int)($m['online_time'] ?? 0);
                    $isOnline = (time() - $lastOnline) < 300;
                    $isInactive = $lastOnline > 0 && (time() - $lastOnline) > 7 * 86400;
                  ?>
                  <span>
                    <span class="mr2">
                      <?php if ($isInactive): ?>
                        <img class="price_img mt2" src="/view/img/icons/excl.png" height="20" alt="Неактивен" title="Не заходил более 7 дней">
                      <?php else: ?>
                        <img class="price_img mt2" src="<?=\core\Races::getSmallAvatar($petAva)?>" alt="">
                      <?php endif; ?>
                    </span>
                    <a class="club_member" href="/profile?id=<?=$m['user_id']?>"><?=htmlspecialchars($m['name'])?></a>
                    <?php if ($isOnline): ?>
                      <img class="price_img" src="/view/image/icons/online.png">
                    <?php endif; ?>
                    <?=$core->formatNumber((int)$m['exp_contributed'])?> -
                    <span class="<?=$roleClass?>"><?=$roleLabel?></span>
                  </span><br>
                <?php endforeach; ?>

                <?= \core\Core::renderPagination($page_num, $maxPage, '/club?id=' . $club['id']) ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php if (!$isMember && !$userClub && $hasInviteHere && $core->user['level'] >= 5): ?>
    <div class="cntr mt10">
      <a href="/club?id=<?=(int)$club['id']?>&amp;accept_invite=1" class="bbtn mt5 mb5">
        <span class="br"><span class="bc">Принять приглашение в клуб</span></span>
      </a>
      <a href="/club?id=<?=(int)$club['id']?>&amp;decline_invite=1" class="bbtn_red mt5 mb5 ml5">
        <span class="br"><span class="bc">Отклонить</span></span>
      </a>
    </div>
  <?php elseif (!$isMember && !$userClub && $core->user['level'] >= 5 && $totalMembers < $maxMembers): ?>
    <div class="cntr mt10">
      <a href="/reception?id=<?=(int)$club['id']?>&amp;apply=1" class="bbtn mt7 mb5">
        <span class="br"><span class="bc">Подать заявку в клуб</span></span>
      </a>
    </div>
  <?php elseif ($isMember && $myRole < \core\Club::ROLE_DIRECTOR): ?>
    <div class="cntr mt10 mb10">
      <a href="/leave_club" class="small c_gray td_un">
        Покинуть клуб
      </a>
    </div>
  <?php endif; ?>

<?php else: ?>

  <!-- NOT IN A CLUB / ABOUT CLUBS VIEW -->
  <div class="ttl lgreen mrg_ttl mt10">
    <div class="tr">
      <div class="tc">О клубах</div>
    </div>
  </div>

  <?php if (!empty($clubNotice)): ?>
    <div class="lplate mt10">
      <div class="wr_c1"><div class="wr_c2"><div class="wr_c3">
        <span class="succes"><?=htmlspecialchars($clubNotice)?></span>
      </div></div></div>
    </div>
  <?php endif; ?>

  <?php if (!empty($pendingInvites)): ?>
    <div class="msg mrg_msg1 mt10 c_brown4">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 p5">
        <div class="font_14 bold green_dark mb5 cntr">Вас пригласили в клуб!</div>
        <?php foreach ($pendingInvites as $idx => $inv): ?>
          <div class="ui_row pt3 pb3">
            <div class="ui_row_body">
              <div class="ui_row_title">
                <a href="/club?id=<?=(int)$inv['club_id']?>" class="orange_dark2"><?=htmlspecialchars($inv['club_name'])?></a>
                <span class="c_gray font_12">(ур. <?=(int)$inv['club_level']?>)</span>
              </div>
              <div class="ui_row_sub">Пригласил: <b><?=htmlspecialchars($inv['inviter_name'] ?: 'Руководство')?></b></div>
            </div>
            <div class="ui_row_act" style="flex-direction: row; gap: 5px;">
              <a href="/club?id=<?=(int)$inv['club_id']?>&amp;accept_invite=1" class="bbtn"><span class="br"><span class="bc">Принять</span></span></a>
              <a href="/club?id=<?=(int)$inv['club_id']?>&amp;decline_invite=1" class="bbtn_red"><span class="br"><span class="bc">Нет</span></span></a>
            </div>
          </div>
          <?php if ($idx < count($pendingInvites) - 1): ?><div class="hr4"></div><?php endif; ?>
        <?php endforeach; ?>
      </div></div></div></div></div>
    </div>
  <?php endif; ?>

  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg">
      <div class="wr_c1">
        <div class="wr_c2">
          <div class="wr_c3">
            <div class="wr_c4 p10">
              <span class="orange_dark2 font_14">
                Клуб – это объединение игроков с общими интересами! В клубе общаются, развивают постройки и помогают друг другу.
              </span>
              <div class="center mt10 mb10">
                <img src="/view/image/item/build1_2.png" alt="">
                <img src="/view/image/item/build2_2.png" alt="">
                <img src="/view/image/item/build3_2.png" alt="">
                <img src="/view/image/item/build4_2.png" alt="">
              </div>
              <div class="center">
                <span class="font_14">
                  Все участники клубов получают дополнительные бонусы к
                  <span><img class="price_img" src="/view/image/icons/expirience.png">опыту</span>,
                  <span><img class="price_img" src="/view/image/icons/heart.png">сердечкам</span> и
                  <span><img class="price_img" src="/view/image/icons/beauty.png">красоте.</span>
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- POPULAR CLUBS / JOIN -->
  <?php if (!empty($popularClubs)): ?>
    <div class="msg mrg_msg1 mt10 c_brown4">
      <div class="wr_bg">
        <div class="wr_c1">
          <div class="wr_c2">
            <div class="wr_c3">
              <div class="wr_c4 p10">
                <div class="font_15 bold mb10 cntr green_dark">Популярные клубы:</div>
                <?php foreach ($popularClubs as $pc): ?>
                  <div class="pb5 pt5" style="border-bottom: 1px dotted #8b5a2b;">
                    <img class="price_img" src="/view/image/icons/club2.png">
                    <a href="/club?id=<?=$pc['id']?>" class="bold orange_dark2"><?=htmlspecialchars($pc['name'])?></a>
                    (Уровень: <?=$pc['level']?>)
                    <a href="/reception?id=<?=$pc['id']?>&apply=1" class="small c_green fr">Подать заявку</a>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  <?php endif; ?>

  <!-- CREATE CLUB CALLOUT -->
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg">
      <div class="wr_c1">
        <div class="wr_c2">
          <div class="wr_c3">
            <div class="wr_c4 p10 cntr">
              <span class="orange_dark2 font_14">
                Либо создайте свой собственный клуб и станьте его Директором!
              </span>
              <br>
              <?php if ($core->user['level'] >= 10): ?>
                <a href="/add_club" class="bbtn_red mt7 mb5">
                  <span class="br"><span class="bc">Создать клуб</span></span>
                </a>
              <?php else: ?>
                <span class="warning ib pad_5t">
                  Создание доступно с <img src="/view/image/icons/up.png">10 уровня.
                </span>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

<?php endif; ?>