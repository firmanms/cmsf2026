<section id="stats" class="stats section">
  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Statistik Kunjungan Website</h2>
    <p>{{ $data['profil']['singkatan'] ?? 'Statistik Pengunjung' }}</p>
  </div><!-- End Section Title -->

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row gy-4">

      <div class="col-lg-3 col-md-6">
        <div class="stats-item d-flex align-items-center w-100 h-100">
          <i class="bi bi-person-fill color-blue flex-shrink-0"></i>
          <div>
            <span id="visitor-stat-today" class="fs-2 fw-bold text-dark">0</span>
            <p>Kunjungan Hari Ini</p>
          </div>
        </div>
      </div><!-- End Stats Item -->

      <div class="col-lg-3 col-md-6">
        <div class="stats-item d-flex align-items-center w-100 h-100">
          <i class="bi bi-calendar3 flex-shrink-0" style="color: #6f42c1;"></i>
          <div>
            <span id="visitor-stat-month" class="fs-2 fw-bold text-dark">0</span>
            <p>Kunjungan Bulan Ini</p>
          </div>
        </div>
      </div><!-- End Stats Item -->

      <div class="col-lg-3 col-md-6">
        <div class="stats-item d-flex align-items-center w-100 h-100">
          <i class="bi bi-people-fill color-orange flex-shrink-0" style="color: #ee6c20;"></i>
          <div>
            <span id="visitor-stat-total" class="fs-2 fw-bold text-dark">0</span>
            <p>Total Pengunjung</p>
          </div>
        </div>
      </div><!-- End Stats Item -->

      <div class="col-lg-3 col-md-6">
        <div class="stats-item d-flex align-items-center w-100 h-100">
          <i class="bi bi-file-bar-graph-fill color-green flex-shrink-0" style="color: #15be56;"></i>
          <div>
            <span id="visitor-stat-hits" class="fs-2 fw-bold text-dark">0</span>
            <p>Total Hits / Tampilan</p>
          </div>
        </div>
      </div><!-- End Stats Item -->

    </div>

  </div>

</section>

<script type="text/javascript">
  document.addEventListener("DOMContentLoaded", function () {
    var backendApi = "{{ rtrim(env('ENDPOINT_BACKEND', 'http://cms2026.test/api'), '/') }}";
    var domain = "{{ !empty($data['profil']['domain']) ? $data['profil']['domain'] : request()->getHost() }}";

    if (backendApi && domain) {
      fetch(backendApi + "/visitor/stats", {
        headers: {
          "Accept": "application/json",
          "x-custom-header": domain
        }
      })
      .then(function(res) { return res.json(); })
      .then(function(res) {
        if (res && res.success && res.data) {
          var d = res.data;
          var elToday = document.getElementById("visitor-stat-today");
          var elMonth = document.getElementById("visitor-stat-month");
          var elTotal = document.getElementById("visitor-stat-total");
          var elHits  = document.getElementById("visitor-stat-hits");

          if (elToday) elToday.innerText = (d.hari_ini || 0).toLocaleString();
          if (elMonth) elMonth.innerText = (d.bulan_ini || 0).toLocaleString();
          if (elTotal) elTotal.innerText = (d.total || 0).toLocaleString();
          if (elHits)  elHits.innerText  = (d.total_hit || 0).toLocaleString();
        }
      })
      .catch(function(err) {
        console.debug("Failed fetching visitor stats", err);
      });
    }
  });
</script>
