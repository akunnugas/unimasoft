        <div class="content-wrapper">
          <div class="row">
            <div class="col-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <div class="row">
                    <div class="col-md-3 mt-2 mb-4">
                      <h2 class="fw-bold">Services</h2>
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
                                  <th>Assets</th>
                                  <th>Description</th>
                                  <th>Action</th>
                                </tr>
                              </thead>
                              <tbody>
                              <?php foreach( $data['Services'] as $Service ) : ?>
                                <tr>
                                  <td>
                                    <img src="<?= BASEURL; ?>/img/datafoto/<?= $Service['img']; ?>" style="border-radius: 100%; max-width: 200px;">
                                  </td>
                                  <td><?= $Service['h4']; ?></td>
                                  <td>
                                    <div class="d-flex">
                                      <a href="<?= BASEURL; ?>/services/ubah/<?= $Service['id'] ?>" type="button" class="btn btn-sm btn-dark btn-rounded btn-fw me-2 tampilModalUbah" data-bs-toggle="modal" data-bs-target="#modal" data-id="<?= $Service['id']; ?>">
                                        <span class="mdi mdi-pencil-outline" style="font-size: 15px;"></span>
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
        </div>
      <!-- modal edit services -->
        <div class="modal fade" id="modal" tabindex="-1" aria-labelledby="titleEditServices" aria-hidden="true">
          <div class="modal-dialog" style="max-width: 610px;">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="modalLabel">Edit Services Data</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <div class="row match height col-md-12 col-12">
                  <form action=" <?= BASEURL; ?>/services/ubah"  enctype="multipart/form-data" method="post">
                    <input type="hidden" name="id" id="id">
                    <input type="hidden" name="fotoLama" id="fotoLama">
                    <div class="row">
                      <div class="col-md-2 mb-3">
                        <label>Asset</label>
                      </div>
                      <div class="col-md-10 form-group">
                        <input class="form-control form-control-sm" id="img" name="img" type="file">
                      </div>
                      <div class="col-md-2 mb-3">
                        <label>Description</label>
                      </div>
                      <div class="col-md-10 form-group">
                        <input type="text" id="h4" class="form-control" name="h4" placeholder="">
                      </div>

                    </div>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-dark" id="addButton">Add</button>
                </form>
              </div>
            </div>
          </div>
        </div><!-- end modal edit services -->

        <script>
    $(function() {
    const BASEURL = window.location.href;
    $('.tombolTambahData').on('click', function(){
        $('formModalLabel').html('Tambah Data Pengajuan')
        $('.modal-footer button[type=submit]').html('Tambah Data');

    });

    $(".tampilModalUbah").click(function () {
		$("#modal").addClass("edit");
		$("#modalLabel").html("Edit Services");
		$(".modal-footer button[type=submit]").html("Edit Data");
		$(".modal-body form").attr("action", `${BASEURL}/ubah`);

		const id = $(this).data("id");

		$.ajax({
            url: `${BASEURL}/getubah`,
            data: { id: id },
            method: "post",
            dataType: "json",
            success: function (data) {
                $("#fotoLama").val(data.img);
                $('#h4').val(data.h4);
                $('#id').val(data.id);
            },
        })
    })
});
  </script>