describe('Testing Cek Produk Halal', () => {
  it('List Cek Produk Halal', () => {
    cy.visit('\/')
    cy.visit('\/public/agama/islam')
    cy.visit('\/public/halal')
    cy.visit('\/public/cari_produk_halal', { timeout: 5000 })
    cy.scrollTo('bottom')
    cy.get('button').contains('load more').click()
  })

  it('Cari Produk Halal', () => {
    cy.visit('\/')
    cy.visit('\/public/agama/islam')
    cy.visit('\/public/halal')
    cy.visit('\/public/cari_produk_halal')
    cy.get('#cari').type('R')
  })


  it('Detail Produk Halal', () => {
    cy.visit('\/')
    cy.visit('\/public/agama/islam')
    cy.visit('\/public/halal')
    cy.visit('\/public/cari_produk_halal')
    cy.get('.title').first().click({force: true});
  })

})