document.addEventListener('DOMContentLoaded', function(){
  var roomId = (window.location.pathname || '').split('/').pop();
  var chatWindow = document.getElementById('chat-window');
  var chatTxt = document.getElementById('chat-txt');
  var chatSend = document.getElementById('chat-send');

  // Render a single message node into the DOM (no persistence)
  function renderMessageDOM(msg){
    var div = document.createElement('div');
    div.className = 'message ' + (msg.from === 'me' ? 'me' : 'them');
    var bub = document.createElement('div');
    bub.className = 'bubble';
    bub.innerHTML = '<strong>' + (msg.name || (msg.from==='me'?'Anda':'Petugas')) + '</strong><br/>' + (msg.text || '');
    div.appendChild(bub);
    chatWindow.appendChild(div);
    chatWindow.scrollTop = chatWindow.scrollHeight;
  }

  // Messages array persisted per-room so conversations can be resumed
  var messages = [];
  function saveMessages(){ try{ localStorage.setItem('chat_messages_' + roomId, JSON.stringify(messages)); }catch(e){} }
  function pushAndRender(msg){ messages.push(msg); renderMessageDOM(msg); saveMessages(); }

  // Load persisted messages if available; otherwise seed from init payload
  try {
    var stored = localStorage.getItem('chat_messages_' + roomId);
    if(stored){
      messages = JSON.parse(stored) || [];
      messages.forEach(function(m){ renderMessageDOM(m); });
    } else {
      // no stored messages yet: seed from init payload (session or ticket)
      var raw = sessionStorage.getItem('chat_init_' + roomId) || localStorage.getItem('chat_ticket_' + roomId);
      if(raw){
        var init = JSON.parse(raw);
        var startedBy = init.restored ? 'Sesi dilanjutkan oleh: ' : 'Sesi dimulai oleh: ';
        if(init){
          if(startedBy) messages.push({ from: 'them', name: 'Sistem', text: startedBy + (init.name || 'Pengguna') });
          if(init.category_label) messages.push({ from: 'them', name: 'Kategori', text: init.category_label });
          if(init.unit_label) messages.push({ from: 'them', name: 'Unit', text: init.unit_label });
          if(init.message) messages.push({ from: 'me', name: init.name, text: init.message });
        }
        messages.forEach(function(m){ renderMessageDOM(m); });
        saveMessages();
      } else {
        // no init payload: default system message
        var sys = { from: 'them', name: 'Sistem', text: 'Sesi chat dimulai. Anda dapat menulis pesan.' };
        messages.push(sys); renderMessageDOM(sys); saveMessages();
      }
    }
  } catch(e) { /* ignore parse errors */ }

  chatSend.addEventListener('click', function(){
    var txt = chatTxt.value.trim();
    if(!txt) return;
    // Use stored name if available
    var raw = sessionStorage.getItem('chat_init_' + roomId) || localStorage.getItem('chat_ticket_' + roomId);
    var name = 'Anda';
    if(raw){ try{ var init = JSON.parse(raw); if(init.name) name = init.name; } catch(e){} }
    // push user message and persist
    pushAndRender({ from: 'me', name: name, text: txt, at: new Date().toISOString() });
    chatTxt.value = '';
    // simulate an admin reply after a short delay and persist it
    setTimeout(function(){
      var reply = { from: 'them', name: 'Petugas', text: 'Terima kasih. Kami menerima pesan Anda: "' + txt.substring(0,120) + '"', at: new Date().toISOString() };
      pushAndRender(reply);
    }, 700 + Math.random()*700);
  });

  // Ticket ID display and copy
  try {
    var ticketEl = document.getElementById('ticket-id');
    var ticketCopy = document.getElementById('ticket-copy');
    if(ticketEl) ticketEl.textContent = roomId || '-';
    if(ticketCopy){
      ticketCopy.addEventListener('click', function(){
        var txt = roomId || '';
        if(!txt) return;
        if(navigator.clipboard && navigator.clipboard.writeText){
          navigator.clipboard.writeText(txt).then(function(){
            ticketCopy.textContent = 'Tersalin';
            setTimeout(function(){ ticketCopy.textContent = 'Salin'; }, 1500);
          }).catch(function(){
            // fallback
            var ta = document.createElement('textarea'); ta.value = txt; document.body.appendChild(ta); ta.select(); try{ document.execCommand('copy'); ticketCopy.textContent='Tersalin'; setTimeout(function(){ ticketCopy.textContent='Salin'; },1500); }catch(e){} ta.remove();
          });
        } else {
          // fallback for older browsers
          var ta = document.createElement('textarea'); ta.value = txt; document.body.appendChild(ta); ta.select(); try{ document.execCommand('copy'); ticketCopy.textContent='Tersalin'; setTimeout(function(){ ticketCopy.textContent='Salin'; },1500); }catch(e){} ta.remove();
        }
      });
    }
  } catch(e) { /* ignore */ }

  chatTxt.addEventListener('keydown', function(e){ if(e.key === 'Enter'){ e.preventDefault(); chatSend.click(); } });
});
