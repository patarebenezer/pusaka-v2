describe('Testing Cek Sertifikat Halal', () => {
  it('Cek Sertifikat Halal', () => {
    cy.visit('\/')
    cy.visit('\/public/agama/islam')
    cy.visit('\/public/halal')
    cy.visit('\/public/cek_sertifikat_halal')
    cy.get('#nomor_sertifikat').type('ID33110000034351120')
    cy.get('button').contains('Cek Nomor').click()
  })

})