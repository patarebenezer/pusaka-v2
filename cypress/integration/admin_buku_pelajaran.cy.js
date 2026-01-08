describe('Testing Menu Buku Pelajaran', () => {
  it('Tambah Data', () => {
    cy.visit('\/login')
    cy.get('#email').type('admin@gmail.com')
    cy.get('#password').type('000000')
    cy.get('form').submit()

    cy.visit('\/admin/buku-pelajaran')
    cy.visit('\/admin/buku-pelajaran/create')
    cy.get('[name="agama_id"]').select('Islam');
    cy.get('[name="jenjang"]').type('SD');
    cy.get('[name="judul"]').type('Test Judul Buku');
    cy.get('.wysiwyag').then(($ele) => {
      $ele.val('Some text').trigger('change')
    })
    cy.get('[name="status_publish"]').select('Publish');
    cy.contains('Simpan').click()
  })

  it('Edit Data', () => {
    cy.get('[data-cy="edit"]').first().click({force: true});
    cy.get('[name="judul"]').type(' Edit');
    cy.contains('Simpan').click()
  })

  it('Delete Data', () => {
    cy.get('[data-cy="delete"]').first().click({force: true});
  })
})
