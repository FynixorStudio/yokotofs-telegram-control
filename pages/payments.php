<?php if (!$activeBot): ?>
    <div class="empty-state"><i class="fas fa-robot"></i><p>Belum ada bot aktif.</p></div>
    <?php return; endif; ?>
<div class="card">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-credit-card"></i> Pembayaran</h3></div>
    <div class="form-group"><label>Chat ID</label><input type="text" id="pay-chatid"></div>
    <div class="form-row">
        <div class="form-group"><label>Judul</label><input type="text" id="pay-title"></div>
        <div class="form-group"><label>Deskripsi</label><input type="text" id="pay-desc"></div>
    </div>
    <div class="form-row">
        <div class="form-group"><label>Payload</label><input type="text" id="pay-payload"></div>
        <div class="form-group"><label>Provider Token</label><input type="text" id="pay-provider"></div>
    </div>
    <div class="form-row">
        <div class="form-group"><label>Mata Uang</label><input type="text" id="pay-currency" value="USD"></div>
        <div class="form-group"><label>Harga (sen)</label><input type="number" id="pay-amount" value="1000"></div>
    </div>
    <button class="btn btn-primary btn-sm" onclick="sendInvoice()"><i class="fas fa-paper-plane"></i> Kirim Invoice</button>
</div>
<script>
async function sendInvoice(){const r=await apiCall('payments','send_invoice',{chat_id:document.getElementById('pay-chatid').value,title:document.getElementById('pay-title').value,description:document.getElementById('pay-desc').value,payload:document.getElementById('pay-payload').value,provider_token:document.getElementById('pay-provider').value,currency:document.getElementById('pay-currency').value,prices:[{label:document.getElementById('pay-title').value,amount:parseInt(document.getElementById('pay-amount').value)}]});r.ok?showToast('Invoice terkirim!'):showToast(r.description||r.error||'Gagal','error');}
</script>
