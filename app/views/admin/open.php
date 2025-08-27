        <div class="content-wrapper">
          <div class="row">
            <div class="col-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <div class="row">
                    <div class="col-md-3 mt-2 mb-4">
                      <h2 class="fw-bold">Opening Hours</h2>
                      <h6>Footer "Opening Hours"</h6>
                    </div>
                    <div class="col-md-9 mt-2 mb-4">
                      <div class="d-flex justify-content-end">

                        <button type="button" class="btn btn-dark btn-rounded btn-fw d-grid gap-2 d-md-block tombolTambahDataa"
                          data-bs-toggle="modal" data-bs-target="#modalOpen">
                          + Tambah Data
                        </button>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-lg-12 mb-3">
                      <div class="card">
                        <div class="card-body my-2">
                          <div class="table-responsive">
                            <table class="table">
                              <thead>
                                <tr>
                                  <th>Jam buka</th>
                                  <th>Aksi</th>
                                </tr>
                              </thead>
                              <tbody>
                              <?php foreach( $data['Open'] as $open ) : ?>
                                <tr>
                                  <td><?= $open['li']; ?></td>
                                  <td>
                                    <div class="d-flex">
                                      <a href="<?= BASEURL; ?>/open/ubahOpen/<?= $open['id'] ?>" type="button" class="btn btn-sm btn-dark btn-rounded btn-fw me-2 tampilModalUbahh" data-bs-toggle="modal" data-bs-target="#modalOpen" data-id="<?= $open['id']; ?>">
                                        <span class="mdi mdi-content-save-edit-outline" style="font-size: 15px;"></span>
                                      </a>
                                      <a href="<?= BASEURL; ?>/open/hapusOpen/<?= $open['id'] ?>" onclick="return confirm ('Hapus data?')" class="btn btn-sm btn-outline-danger btn-rounded btn-fw delete-button" >
                                        <span class="mdi mdi-trash-can" style="font-size: 15px;"></span>
                                      </a>
                                    </div>
                                  </td>
                                </tr>
                                <?php endforeach?>
                              </tbody>
                            </table>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

      <!-- modal opening hours -->
      <div class="modal fade" id="modalOpen" tabindex="-1" aria-labelledby="openinghoursLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="modalLabelOpen">Add Footer "Opening Hours"</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form action="<?= BASEURL; ?>/footer/tambahOpen" method="post">
                <input type="hidden" name="id" id="id">
                <div class="row g-3">
                  <div class="col-md-12">
                    <label for="openhour" class="form-label">Days, Description, Open and Close Hours</label>
                    <input type="text" class="form-control" id="li" name="li">
                  </div>
                </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-dark" id="editButton">Add</button>
              <form>
            </div>
          </div>
        </div>
      </div><!-- end modal opening hours -->

    <script>
      $(function() {
      const BASEURL = window.location.href;
      $('.tombolTambahDataa').on('click', function(){
          $('formModalLabel').html('Add Footer "Opening Hours"')
          $('.modal-footer button[type=submit]').html('Add');
          $(".modal-body form").attr("action", `${BASEURL}/tambahOpen`);
      });

      $(".tampilModalUbahh").click(function () {
      $("#modalOpen").addClass("edit");
      $("#modalLabelOpen").html('Edit Footer "Opening Hours"');
      $(".modal-footer button[type=submit]").html("Edit");
      $(".modal-body form").attr("action", `${BASEURL}/ubahOpen`);

      const id = $(this).data("id");
      console.log(id);

      $.ajax({
              url: `${BASEURL}/getUbahOpen`,
              data: { id: id },
              method: "post",
              dataType: "json",
              success: function (data) {
                  $('#li').val(data.li);
                  $('#id').val(data.id);
              },
          })
      })
  });
  </script>

    <script>
      $(function() {
      const BASEURL = window.location.href;
      $('.tombolTambahDataa').on('click', function(){
          $('formModalLabel').html('Add Footer "Opening Hours"')
          $('.modal-footer button[type=submit]').html('Add');
          $(".modal-body form").attr("action", `${BASEURL}/tambahOpen`);
      });

      $(".tampilModalUbahhh").click(function () {
      $("#modalOpen").addClass("edit");
      $("#modalLabelOpen").html('Edit Footer "Opening Hours"');
      $(".modal-footer button[type=submit]").html("Edit");
      $(".modal-body form").attr("action", `${BASEURL}/ubahOpen`);

      const id = $(this).data("id");
      console.log(id);

      $.ajax({
              url: `${BASEURL}/getUbahOpen`,
              data: { id: id },
              method: "post",
              dataType: "json",
              success: function (data) {
                  $('#link').val(data.link);
                  $('#p').val(data.p);
                  $('#p').val(data.p);
                  $('#id').val(data.id);
              },
          })
      })
  });
  </script>