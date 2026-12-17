<footer style="background:var(--blue-900);color:rgba(255,255,255,.65);margin-top:64px;padding:48px 0 20px">
  <div class="container">
    <div style="display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:40px;margin-bottom:32px;flex-wrap:wrap">
      <div>
        <div class="logo" style="margin-bottom:12px"><div class="logo-box">📦</div> ProjectMandi</div>
        <p style="font-size:.83rem;line-height:1.7;max-width:240px">India's premier marketplace for student academic projects. Learn, earn, and grow together.</p>
      </div>
      <div>
        <h4 style="font-family:'Syne',sans-serif;color:#fff;font-size:.88rem;margin-bottom:14px">Explore</h4>
        <ul style="list-style:none;display:flex;flex-direction:column;gap:8px">
          <li><a href="browse.php" style="font-size:.83rem;color:rgba(255,255,255,.6);transition:color .2s">Browse Projects</a></li>
          <li><a href="browse.php?cat=AI%2FML" style="font-size:.83rem;color:rgba(255,255,255,.6)">AI/ML Projects</a></li>
          <li><a href="browse.php?cat=Web+Development" style="font-size:.83rem;color:rgba(255,255,255,.6)">Web Dev</a></li>
        </ul>
      </div>
      <div>
        <h4 style="font-family:'Syne',sans-serif;color:#fff;font-size:.88rem;margin-bottom:14px">Sellers</h4>
        <ul style="list-style:none;display:flex;flex-direction:column;gap:8px">
          <li><a href="register.php" style="font-size:.83rem;color:rgba(255,255,255,.6)">Start Selling</a></li>
          <li><a href="upload.php" style="font-size:.83rem;color:rgba(255,255,255,.6)">Upload Project</a></li>
          <li><a href="seller_dashboard.php" style="font-size:.83rem;color:rgba(255,255,255,.6)">Dashboard</a></li>
        </ul>
      </div>
      <div>
        <h4 style="font-family:'Syne',sans-serif;color:#fff;font-size:.88rem;margin-bottom:14px">Account</h4>
        <ul style="list-style:none;display:flex;flex-direction:column;gap:8px">
          <li><a href="login.php" style="font-size:.83rem;color:rgba(255,255,255,.6)">Login</a></li>
          <li><a href="register.php" style="font-size:.83rem;color:rgba(255,255,255,.6)">Register</a></li>
          <li><a href="buyer_dashboard.php" style="font-size:.83rem;color:rgba(255,255,255,.6)">My Library</a></li>
        </ul>
      </div>
    </div>
    <div style="background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:10px;padding:12px 16px;margin-bottom:20px;font-size:.78rem;line-height:1.6;text-align:center">
      ⚠️ <strong style="color:var(--accent)">Academic Integrity:</strong> Projects are for <strong>learning and reference only</strong>. Submitting purchased work as your own violates institutional policies. ProjectMandi discourages academic dishonesty.
    </div>
    <div style="border-top:1px solid rgba(255,255,255,.1);padding-top:16px;display:flex;justify-content:space-between;font-size:.78rem;flex-wrap:wrap;gap:8px">
      <span>© <?= date('Y') ?> ProjectMandi. All rights reserved.</span>
      <span>Made with ❤️ for Indian Students</span>
    </div>
  </div>
</footer>
</body>
</html>
