        <div class="content-wrapper">
          <div class="row">
            <div class="col-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <div class="row">
                  <?php foreach( $data['about'] as $about ) : ?>
                    <div class="col-lg-12 mt-2 mb-4">
                      <h2 class="fw-bold">About Us</h2>
                    </div>
                    <div class="col-12 col-md-10 fs-6 mb-3">
                      <div class="card">
                        <div class="card-body my-2">
                          <?= $about['p']; ?>
                        </div>
                      </div>
                    </div>
                    <div class="col-12 col-md-2 d-grid gap-2 d-md-block">
                      <a type="button" href="<?= BASEURL; ?>/homeAdmin/ubah/<?= $about['id'] ?>" data-id="<?= $about['id'] ?>"
                        class="btn btn-dark btn-rounded btn-fw d-flex justify-content-center align-items-center tampilModalUbah"
                        data-bs-toggle="modal" data-bs-target="#modal">
                        <span class="d-md-none me-2 fs-5">Edit</span>
                        <span class="mdi mdi-content-save-edit-outline" style="font-size: 30px"></span>
                      </a>
                    </div>
                    <?php endforeach?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

      <!-- modal about us -->
      <div class="modal fade" id="modal" tabindex="-1" aria-labelledby="aboutusLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="modalLabel">Edit About Us</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form action="<?= BASEURL; ?>/aboutUs/ubah" method="post">
              <input type="hidden" name="id" id="id">
                <div class="mb-3">
                  <label for="aboutus" class="form-label">About Us Description</label>
                  <div class="d-flex justify-content-center align-items-center mt-3">
                    <div class="form-text-area">
                      <textarea style="border: 1px solid #ced4da; border-radius: 15px; padding: 15px; width:100%;" id="p"
                        name="p" rows="10" cols="38" >
                      </textarea>
                    </div>
                  </div>
                </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-dark" id="editButton">Edit</button>
              </form>
            </div>
          </div>
        </div>
      </div>

      <script>
    $(function() {
    const BASEURL = window.location.href;
    $('.tombolTambahData').on('click', function(){
        $('formModalLabel').html('Tambah Data Pengajuan')
        $('.modal-footer button[type=submit]').html('Tambah Data');

    });

    $(".tampilModalUbah").click(function () {
		$("#modal").addClass("edit");
		$("#modalLabel").html("Edit About Us");
		$(".modal-footer button[type=submit]").html("Edit Data");
		$(".modal-body form").attr("action", `${BASEURL}/ubah`);

		const id = $(this).data("id");

		$.ajax({
            url: `${BASEURL}/getubah`,
            data: { id: id },
            method: "post",
            dataType: "json",
            success: function (data) {
                $('#p').val(data.p);
                $('#id').val(data.id);
            },
        })
    })
});
  </script>