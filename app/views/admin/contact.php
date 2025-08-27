        <div class="content-wrapper">
          <div class="row">
            <div class="col-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <div class="row">
                    <div class="col-lg-12 mt-2 mb-4">
                      <h2 class="fw-bold">Contact Us</h2>
                      <h6>Footer "Contact Us"</h6>
                    </div>
                    <?php foreach( $data['contact'] as $contact ) : ?>
                    <div class="col-12 col-md-10 fs-5 mb-3">
                      <div class="card">
                        <div class="card-body my-2">
                          <div class="mb-3">
                            <p class="fs-6">
                              <span class="fw-bold">Alamat :</span>
                              <a href="<?= $contact['maps']; ?>" target="_blank"
                                class="text-decoration-none text-dark fs-6">
                                <?= $contact['p']; ?>
                              </a>
                            </p>
                          </div>
                          <div class="mb-3">
                            <p class="fs-6"> <span class="fw-bold">No. Telp :</span>
                              <a href="<?= $contact['linkNomor']; ?>" target="_blank" class="text-decoration-none text-dark fs-6">
                                <?= $contact['nomor']; ?>
                              </a>
                            </p>
                          </div>
                          <div class="mb-3">
                            <p class="fs-6"> <span class="fw-bold me-2">Social Media : </span>
                              <a href="<?= $contact['linkIG']; ?>" class="text-dark text-decoration-none" target="_blank"><i class='<?= $contact['iconIG']; ?> me-1 text-decoration-none'></i></a>
                              <a href="<?= $contact['linkFB']; ?>" class="text-dark text-decoration-none" target="_blank"><i class='<?= $contact['iconFB']; ?> me-1 text-decoration-none'></i></a>
                              <?php endforeach?>
                            </p>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-12 col-md-2 d-grid gap-2 d-md-block">
                        <a href="<?= BASEURL; ?>/contact/ubah/<?= $contact['id'] ?>" type="button" class="btn btn-dark btn-rounded btn-fw d-flex justify-content-center align-items-center tampilModalUbah" data-bs-toggle="modal" data-bs-target="#modal" data-id="<?= $contact['id']; ?>">
                            <span class="d-md-none me-2 fs-5">Edit</span>
                            <span class="mdi mdi-content-save-edit-outline" style="font-size: 30px"></span>
                        </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      <!-- modal contact us -->
      <div class="modal fade" id="modal" tabindex="-1" aria-labelledby="footercontactusLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="footercontactusLabel">Edit Footer "Contact Us"</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form action="<?= BASEURL; ?>/contact/ubah" method="post">
              <input type="hidden" name="id" id="id">
                <div class="row g-3">
                  <div class="col-md-6">
                    <label for="address" class="form-label">Address:</label>
                    <input type="text" class="form-control" id="p" name="p">
                  </div>
                  <div class="col-md-6">
                    <label for="addressURL" class="form-label">Address URL:</label>
                    <input type="text" class="form-control" id="maps" name="maps"
                      placeholder="Ex: https://maps.app.goo.gl/ZquQicMUsFnd3Unr7">
                  </div>
                  <div class="col-md-3">
                    <label for="contact" class="form-label">Contact:</label>
                    <div class="input-group">
                      <input type="text" class="form-control" id="nomor" name="nomor">
                    </div>
                  </div>
                  <div class="col-md-3">
                    <label for="contactURL" class="form-label">Contact URL:</label>
                    <input type="text" class="form-control" id="linkNomor" name="linkNomor"
                      placeholder="Ex: tel:+6281343099431">
                  </div>
                  <div class="col-md-3">
                    <label for="instagram" class="form-label">Instagram URL:</label>
                    <div class="input-group">
                      <div class="input-group-text"><i class='ti ti-instagram'></i></div>
                      <input type="text" class="form-control" id="linkIG" name="linkIG"
                        placeholder="Ex: https://www.instagram.com/unimasoft_id/">
                    </div>
                  </div>
                  <div class="col-md-3">
                    <label for="facebook" class="form-label">Facebook URL :</label>
                    <div class="input-group">
                      <div class="input-group-text"><i class='ti ti-facebook'></i></div>
                      <input type="text" class="form-control" id="linkFB" name="linkFB"
                        placeholder="Ex: https://web.facebook.com/unimasoft.team/">
                    </div>
                  </div>
                </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-dark" id="editButton">Edit</button>
              <form>
            </div>
          </div>
        </div>
      </div> <!-- end modal contact us -->

    <script>
      $(function() {
      const BASEURL = window.location.href;
      $('.tombolTambahData').on('click', function(){
          $('formModalLabel').html('Add Footer "Opening Hours"')
          $('.modal-footer button[type=submit]').html('Add');
      });

      $(".tampilModalUbah").click(function () {
      $("#modal").addClass("edit");
      $("#modalLabel").html('Edit Footer "Contact Us"');
      $(".modal-footer button[type=submit]").html("Edit");
      $(".modal-body form").attr("action", `${BASEURL}/ubah`);

      const id = $(this).data("id");
      console.log(id);

      $.ajax({
              url: `${BASEURL}/getubah`,
              data: { id: id },
              method: "post",
              dataType: "json",
              success: function (data) {
                  $('#maps').val(data.maps);
                  $('#p').val(data.p);  
                  $('#linkIG').val(data.linkIG);
                  $('#linkFB').val(data.linkFB);
                  $('#linkNomor').val(data.linkNomor);
                  $('#nomor').val(data.nomor);
                  $('#id').val(data.id);
              },
          })
      })
  });
  </script>