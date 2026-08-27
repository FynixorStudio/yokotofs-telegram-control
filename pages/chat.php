<?php if (!$activeBot): ?>
    <div class="empty-state"><i class="fas fa-robot"></i><p>Belum ada bot aktif. Pilih bot di halaman <strong>My Bots</strong>.</p></div>
    <?php return; endif; ?>
<div class="chat-layout">
    <div class="chat-sidebar">
        <div class="chat-sidebar-header">
            <input type="text" id="chat-search" placeholder="Cari chat..." oninput="filterChats()">
        </div>
        <div class="chat-list" id="chat-list">
            <div class="empty-state" style="margin-top:30px;"><i class="fas fa-comments"></i><p>Belum ada chat</p><p style="font-size:0.65rem;">Klik refresh untuk memuat</p></div>
        </div>
    </div>
    <div class="chat-main">
        <div class="chat-main-header" id="chat-main-header" style="display:none;">
            <div class="chat-main-header-left">
                <div class="chat-contact-avatar" id="chat-header-avatar"><i class="fas fa-user"></i></div>
                <div class="chat-main-header-info">
                    <h4 id="chat-header-name">-</h4>
                    <p id="chat-header-status">-</p>
                </div>
            </div>
            <div style="display:flex;gap:4px;">
                <button class="btn btn-ghost btn-sm" onclick="toggleUserDetail()" title="Info User"><i class="fas fa-info-circle"></i></button>
                <button class="btn btn-ghost btn-sm" onclick="refreshMessages()" title="Refresh"><i class="fas fa-sync"></i></button>
            </div>
        </div>
        <div class="chat-messages" id="chat-messages">
            <div class="empty-state" style="margin-top:60px;">
                <i class="fas fa-comments"></i>
                <p>Pilih chat untuk melihat pesan</p>
                <p style="font-size:0.7rem;margin-top:4px;">Klik tombol refresh untuk memuat update</p>
            </div>
        </div>
        <div class="chat-input-bar" id="chat-input-bar" style="display:none;">
            <input type="text" id="chat-msg-input" placeholder="Ketik pesan..." onkeydown="if(event.key==='Enter')sendChatMessage()">
            <button class="btn btn-primary btn-sm" onclick="sendChatMessage()"><i class="fas fa-paper-plane"></i></button>
        </div>
    </div>
    <div class="user-detail-panel" id="user-detail-panel" style="display:none;">
        <div class="user-detail-header">
            <div class="user-detail-avatar" id="detail-avatar"><i class="fas fa-user"></i></div>
            <div class="user-detail-name" id="detail-name">-</div>
            <div class="user-detail-username" id="detail-username">-</div>
        </div>
        <div class="user-detail-section">
            <h5>Info User</h5>
            <div class="user-detail-row"><span>User ID</span><span id="detail-id">-</span></div>
            <div class="user-detail-row"><span>Nama Depan</span><span id="detail-first">-</span></div>
            <div class="user-detail-row"><span>Nama Belakang</span><span id="detail-last">-</span></div>
            <div class="user-detail-row"><span>Bahasa</span><span id="detail-lang">-</span></div>
            <div class="user-detail-row"><span>Bot</span><span id="detail-isbot">-</span></div>
            <div class="user-detail-row"><span>Premium</span><span id="detail-premium">-</span></div>
        </div>
        <div class="user-detail-section">
            <h5>Info Chat</h5>
            <div class="user-detail-row"><span>Chat ID</span><span id="detail-chatid">-</span></div>
            <div class="user-detail-row"><span>Tipe</span><span id="detail-chattype">-</span></div>
            <div class="user-detail-row"><span>Pesan Terakhir</span><span id="detail-lastmsg" style="font-size:0.7rem;max-width:130px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">-</span></div>
        </div>
        <div class="user-detail-section">
            <h5>Label</h5>
            <div class="user-labels" id="detail-labels"><span class="user-label" style="cursor:pointer;" onclick="addLabel()">+ Tambah</span></div>
        </div>
        <div class="user-detail-actions">
            <button class="btn btn-danger btn-sm" onclick="blockUser()"><i class="fas fa-ban"></i> Blokir User</button>
            <button class="btn btn-success btn-sm" onclick="unbanUser()"><i class="fas fa-check"></i> Unblock User</button>
            <button class="btn btn-warning btn-sm" onclick="restrictUser()"><i class="fas fa-lock"></i> Restrict</button>
            <button class="btn btn-primary btn-sm" onclick="promoteUser()"><i class="fas fa-arrow-up"></i> Promote</button>
        </div>
    </div>
</div>
<script>
let allChats={},currentChatId=null,currentUserId=null,userLabels={};
function loadLabels(){try{userLabels=JSON.parse(localStorage.getItem('userLabels')||'{}')}catch(e){userLabels={}}}
function saveLabels(){localStorage.setItem('userLabels',JSON.stringify(userLabels))}

async function loadUpdates(){
    document.getElementById('chat-list').innerHTML='<div style="text-align:center;padding:20px;color:var(--text-muted);font-size:0.8rem;"><div class="spinner" style="margin:0 auto 8px;"></div>Memuat pesan...</div>';

    // Cek webhook dulu, kalau aktif harus dihapus dulu
    const whRes = await apiCall('webhook', 'get');
    if (whRes.ok && whRes.result && whRes.result.url) {
        document.getElementById('chat-list').innerHTML='<div style="text-align:center;padding:20px;color:var(--text-muted);font-size:0.8rem;"><div class="spinner" style="margin:0 auto 8px;"></div>Webhook aktif, menghapus webhook...</div>';
        await apiCall('webhook', 'delete');
    }

    const res=await apiCall('chat','get_history',{limit:100});
    if(!res.ok||!res.result||res.result.length===0){
        const errMsg = res.error || 'Tidak ada pesan ditemukan';
        let extra = '';
        if (errMsg.includes('409') || errMsg.includes('webhook')) {
            extra = '<p style="font-size:0.65rem;margin-top:4px;color:var(--warning);">Webhook masih aktif. Coba lagi.</p>';
        } else {
            extra = '<p style="font-size:0.65rem;margin-top:4px;">Pastikan bot sudah menerima pesan</p>';
        }
        document.getElementById('chat-list').innerHTML='<div class="empty-state" style="margin-top:30px;"><i class="fas fa-comments"></i><p>Tidak ada pesan ditemukan</p>'+extra+'</div>';
        return;
    }
    allChats={};
    res.result.forEach(u=>{
        const msg=u.message||u.edited_message||u.channel_post||u.edited_channel_post;
        if(!msg)return;
        const chat=msg.chat||{},from=msg.from||{},chatId=chat.id;
        if(!chatId)return;
        if(!allChats[chatId]){
            allChats[chatId]={id:chatId,title:chat.title||chat.first_name||'Unknown',username:chat.username||from.username||'',type:chat.type||'private',avatar:null,messages:[],from:from,chat:chat,lastTime:msg.date};
        }
        allChats[chatId].messages.push(msg);
        if(msg.date>allChats[chatId].lastTime)allChats[chatId].lastTime=msg.date;
        allChats[chatId].from=from;
        allChats[chatId].chat=chat;
    });
    renderChatList();
}

function renderChatList(){
    const el=document.getElementById('chat-list');
    const sorted=Object.values(allChats).sort((a,b)=>b.lastTime-a.lastTime);
    if(sorted.length===0){
        el.innerHTML='<div class="empty-state" style="margin-top:30px;"><i class="fas fa-comments"></i><p>Tidak ada chat ditemukan</p></div>';
        return;
    }
    let html='';
    sorted.forEach(c=>{
        const lastMsg=c.messages[c.messages.length-1];
        const preview=(lastMsg.text||lastMsg.caption||'[Media]').substring(0,35);
        const time=new Date(c.lastTime*1000).toLocaleTimeString([],{hour:'2-digit',minute:'2-digit'});
        const labels=userLabels[c.id]||[];
        const labelHtml=labels.map(l=>'<span class="user-label" style="font-size:0.55rem;padding:1px 4px;">'+l+'</span>').join('');
        html+=`<div class="chat-contact ${c.id==currentChatId?'active':''}" onclick="openChat(${c.id})">
            <div class="chat-contact-avatar" id="avatar-${c.id}">${c.avatar?'<img src="'+c.avatar+'">':'<i class="fas fa-'+(c.type==='private'?'user':'users')+'"></i>'}</div>
            <div class="chat-contact-info">
                <div style="display:flex;justify-content:space-between;align-items:center;"><span class="chat-contact-name">${c.title}</span><span class="chat-contact-time">${time}</span></div>
                <div class="chat-contact-user">@${c.username||c.type}</div>
                <div class="chat-contact-preview">${escapeHtml(preview)}</div>
                ${labelHtml?'<div style="margin-top:2px;">'+labelHtml+'</div>':''}
            </div></div>`;
    });
    el.innerHTML=html;
    sorted.forEach(c=>{if(c.from&&c.from.id&&!c.avatar)loadAvatar(c.id,c.from.id)});
}

async function loadAvatar(chatId,userId){
    const res=await apiCall('chat','get_profile_photos',{user_id:userId,limit:1});
    if(res.ok&&res.result&&res.result.photos&&res.result.photos.length>0){
        const fileId=res.result.photos[0][res.result.photos[0].length-1].file_id;
        const proxy='api.php?page=chat&action=file&file_id='+encodeURIComponent(fileId);
        const av=document.getElementById('avatar-'+chatId);
        if(av)av.innerHTML='<img src="'+proxy+'">';
        if(allChats[chatId])allChats[chatId].avatar=proxy;
    }
}

function openChat(chatId){
    currentChatId=chatId;
    const chat=allChats[chatId];
    if(!chat)return;
    document.getElementById('chat-main-header').style.display='flex';
    document.getElementById('chat-input-bar').style.display='flex';
    document.getElementById('chat-header-name').textContent=chat.title;
    document.getElementById('chat-header-status').textContent='@'+(chat.username||chat.type)+' | '+chat.type;
    const av=document.getElementById('chat-header-avatar');
    av.innerHTML=chat.avatar?'<img src="'+chat.avatar+'">':'<i class="fas fa-'+(chat.type==='private'?'user':'users')+'"></i>';
    renderMessages(chat);updateUserInfo(chat);renderChatList();
}

function renderMessages(chat){
    const el=document.getElementById('chat-messages');
    if(chat.messages.length===0){el.innerHTML='<div class="empty-state" style="margin-top:40px;"><i class="fas fa-comment-slash"></i><p>Tidak ada pesan</p></div>';return;}
    let html='';
    chat.messages.forEach(m=>{
        const isMe=m.from&&m.from.is_bot;
        const sender=m.from?(m.from.first_name||'Unknown'):(m.chat?m.chat.title:'Unknown');
        const text=m.text||m.caption||'[Media]';
        const time=new Date(m.date*1000).toLocaleTimeString([],{hour:'2-digit',minute:'2-digit'});
        html+=`<div class="message ${isMe?'sent':'received'}">
            ${!isMe?'<div class="message-sender">'+sender+(m.from&&m.from.username?' @'+m.from.username:'')+'</div>':''}
            <div>${escapeHtml(text)}</div>
            <div class="message-time">${time} | #${m.message_id}</div></div>`;
    });
    el.innerHTML=html;
    el.scrollTop=el.scrollHeight;
}

function updateUserInfo(chat){
    const f=chat.from||{};
    document.getElementById('detail-name').textContent=f.first_name||chat.title||'-';
    document.getElementById('detail-username').textContent=f.username?'@'+f.username:'@'+(chat.username||'-');
    document.getElementById('detail-id').textContent=f.id||chat.id;
    document.getElementById('detail-first').textContent=f.first_name||'-';
    document.getElementById('detail-last').textContent=f.last_name||'-';
    document.getElementById('detail-lang').textContent=f.language_code||'-';
    document.getElementById('detail-isbot').textContent=f.is_bot?'Ya':'Tidak';
    document.getElementById('detail-premium').textContent=f.is_premium?'Ya':'Tidak';
    document.getElementById('detail-chatid').textContent=chat.id;
    document.getElementById('detail-chattype').textContent=chat.type;
    const lastMsg=chat.messages[chat.messages.length-1];
    document.getElementById('detail-lastmsg').textContent=lastMsg?(lastMsg.text||lastMsg.caption||'[Media]').substring(0,50):'-';
    const labels=userLabels[chat.id]||[];
    let labelsHtml=labels.map((l,i)=>'<span class="user-label">'+l+' <span style="cursor:pointer;margin-left:2px;" onclick="removeLabel('+chat.id+','+i+')">&times;</span></span>').join('');
    labelsHtml+='<span class="user-label" style="cursor:pointer;" onclick="addLabel()">+ Tambah</span>';
    document.getElementById('detail-labels').innerHTML=labelsHtml;
    const av=document.getElementById('detail-avatar');
    av.innerHTML=chat.avatar?'<img src="'+chat.avatar+'">':'<i class="fas fa-user"></i>';
    currentUserId=f.id||null;
}

function toggleUserDetail(){const p=document.getElementById('user-detail-panel');p.style.display=p.style.display==='none'?'flex':'none';}
function addLabel(){const label=prompt('Masukkan label:');if(!label||!currentChatId)return;if(!userLabels[currentChatId])userLabels[currentChatId]=[];userLabels[currentChatId].push(label.trim());saveLabels();updateUserInfo(allChats[currentChatId]);renderChatList();}
function removeLabel(cid,i){if(userLabels[cid]){userLabels[cid].splice(i,1);saveLabels();updateUserInfo(allChats[cid]);renderChatList();}}
async function blockUser(){if(!currentChatId||!confirm('Blokir user ini?'))return;const r=await apiCall('members','ban',{chat_id:currentChatId,user_id:currentUserId});r.ok?showToast('User diblokir!'):showToast(r.description||r.error||'Gagal','error');}
async function unbanUser(){if(!currentChatId||!confirm('Unblock user ini?'))return;const r=await apiCall('members','unban',{chat_id:currentChatId,user_id:currentUserId});r.ok?showToast('User di-unblock!'):showToast(r.description||r.error||'Gagal','error');}
async function restrictUser(){if(!currentChatId||!currentUserId)return;const r=await apiCall('members','restrict',{chat_id:currentChatId,user_id:currentUserId,permissions:{can_send_messages:false,can_send_media_messages:false,can_send_other_messages:false,can_add_web_page_previews:false}});r.ok?showToast('User direstrict!'):showToast(r.description||r.error||'Gagal','error');}
async function promoteUser(){if(!currentChatId||!currentUserId)return;const r=await apiCall('members','promote',{chat_id:currentChatId,user_id:currentUserId,rights:{}});r.ok?showToast('User dipromote!'):showToast(r.description||r.error||'Gagal','error');}
async function sendChatMessage(){if(!currentChatId)return;const input=document.getElementById('chat-msg-input');const text=input.value.trim();if(!text)return;const r=await apiCall('send','message',{chat_id:currentChatId,text});if(r.ok){input.value='';if(allChats[currentChatId]){allChats[currentChatId].messages.push({from:{first_name:'Bot',is_bot:true},text,date:Math.floor(Date.now()/1000),message_id:r.result?r.result.message_id:0});allChats[currentChatId].lastTime=Math.floor(Date.now()/1000);renderMessages(allChats[currentChatId]);renderChatList();}showToast('Pesan terkirim!');}else{showToast(r.description||r.error||'Gagal kirim','error');}}
function filterChats(){const q=document.getElementById('chat-search').value.toLowerCase();document.querySelectorAll('.chat-contact').forEach(el=>{el.style.display=el.textContent.toLowerCase().includes(q)?'':'none';});}
function refreshMessages(){loadUpdates();}
function escapeHtml(str){if(!str)return'';return str.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');}
document.addEventListener('DOMContentLoaded', function(){ loadLabels(); loadUpdates(); });
</script>
