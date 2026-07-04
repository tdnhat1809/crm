  <!-- Footer -->
  <footer class="mt-auto py-6 border-t border-slate-200 bg-white text-center text-xs text-slate-500">
    <div class="container-fluid flex flex-col sm:flex-row justify-between items-center px-6 gap-2">
      <p>&copy; 2026-2027 Nhat CRM Command Center. Tất cả quyền được bảo lưu.</p>
      <p>Version 2.0.0 (Premium UI/UX Edition)</p>
    </div>
  </footer>

</div><!-- Wrapper end -->

<!-- Required libraries -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Sidebar toggling logic -->
<script>
  $(document).ready(function() {
    $('#sidebar-toggle').click(function(e) {
      e.stopPropagation();
      $('#sidebar-container').toggleClass('-translate-x-full');
    });

    $('#sidebar-close').click(function() {
      $('#sidebar-container').addClass('-translate-x-full');
    });

    // Sidebar closing on outside click
    $(document).click(function(e) {
      if (!$(e.target).closest('#sidebar-container').length && !$(e.target).closest('#sidebar-toggle').length) {
        $('#sidebar-container').addClass('-translate-x-full');
      }
    });

    // 3D Tilt interaction for glass cards & panels
    const cards = document.querySelectorAll('.glass-card, .glass-panel');
    cards.forEach(card => {
      card.addEventListener('mousemove', e => {
        const rect = card.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;
        const xc = rect.width / 2;
        const yc = rect.height / 2;
        const dx = x - xc;
        const dy = y - yc;
        const tiltX = (dy / yc) * -5; // 5 deg max tilt
        const tiltY = (dx / xc) * 5;
        card.style.transform = `perspective(1000px) rotateX(${tiltX}deg) rotateY(${tiltY}deg) scale3d(1.015, 1.015, 1.015)`;
        card.style.boxShadow = `0 15px 30px rgba(0, 0, 0, 0.08), 0 1px 3px rgba(0, 0, 0, 0.02)`;
      });
      card.addEventListener('mouseleave', () => {
        card.style.transform = `perspective(1000px) rotateX(0deg) rotateY(0deg) scale3d(1, 1, 1)`;
        card.style.boxShadow = ``;
      });
    });
  });
</script>

@stack('scripts')
</body>
</html>
