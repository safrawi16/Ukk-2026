    </div><!-- end page-content -->
</div><!-- end main-content -->
</div><!-- end wrapper -->

<!-- MODAL OVERLAY (global) -->
<div class="modal-overlay" id="globalModal">
    <div class="modal-box" id="modalBox"></div>
</div>

<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
}
function openModal(html) {
    document.getElementById('modalBox').innerHTML = html;
    document.getElementById('globalModal').classList.add('show');
}
function closeModal() {
    document.getElementById('globalModal').classList.remove('show');
}
document.getElementById('globalModal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});

// Responsive
if (window.innerWidth <= 768) {
    document.getElementById('menuBtn').style.display = 'block';
}
</script>
</body>
</html>
