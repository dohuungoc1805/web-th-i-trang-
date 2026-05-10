<div id="chat-box" class="hidden fixed bottom-0 right-4 w-80 max-w-[90vw] bg-white border border-stone-200 shadow-xl rounded-t-lg z-50 flex flex-col" style="height: 360px">
    <div class="flex items-center justify-between px-3 py-2 border-b bg-stone-900 text-white rounded-t-lg">
        <span class="text-sm font-medium">Assistant</span>
        <button type="button" id="chat-close" class="text-stone-300 hover:text-white text-lg leading-none">&times;</button>
    </div>
    <div id="chat-messages" class="flex-1 overflow-y-auto p-3 text-sm space-y-2 bg-stone-50"></div>
    <form id="chat-form" class="p-2 border-t flex gap-1">
        @csrf
        <input id="chat-input" class="flex-1 rounded border border-stone-300 text-sm px-2 py-1" type="text" placeholder="Type a message..." autocomplete="off" />
        <button class="rounded bg-stone-900 text-white text-sm px-2 py-1" type="submit">Send</button>
    </form>
</div>
<button type="button" id="chat-fab" class="fixed bottom-4 right-4 z-40 rounded-full bg-stone-900 text-white w-12 h-12 shadow-lg text-xl" aria-label="Open chat">💬</button>
<script>
document.getElementById('chat-fab')?.addEventListener('click',()=>{document.getElementById('chat-box').classList.remove('hidden');});
document.getElementById('chat-close')?.addEventListener('click',()=>{document.getElementById('chat-box').classList.add('hidden');});
document.getElementById('chat-form')?.addEventListener('submit', async (e) => {
  e.preventDefault();
  const input = document.getElementById('chat-input');
  const text = (input.value||'').trim();
  if (!text) return;
  const box = document.getElementById('chat-messages');
  const append = (role, msg) => {
    const d = document.createElement('div');
    d.className = role==='user' ? 'text-right' : 'text-left';
    d.innerHTML = '<span class="inline-block px-2 py-1 rounded '+(role==='user'?'bg-stone-200':'bg-white border')+'">'+msg.replace(/</g,'&lt;')+'</span>';
    box.appendChild(d); box.scrollTop = box.scrollHeight;
  };
  append('user', text); input.value='';
  const token = document.querySelector('meta[name=csrf-token]').getAttribute('content');
  try {
    const res = await fetch('{{ url('/chat') }}', {method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':token,'Accept':'application/json'},body:JSON.stringify({message:text})});
    const data = await res.json();
    append('bot', data.reply || 'No reply');
  } catch (err) { append('bot', 'Request failed.'); }
});
</script>
