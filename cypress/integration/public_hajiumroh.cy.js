describe('Testing Menu Haji & Umroh', () => {
  it('Cari Estimasi Jika Kode Tidak Ditemukan', () => {
    cy.visit('\/')
    cy.visit('\/public/agama/islam')
    cy.visit('\/public/agama/islam/haji/estimasi')
    cy.get('#nomor_porsi').type('13015799993')
    cy.get('button').contains('Cari Nomor Porsi').click()
    cy.contains('Cari Nomor Porsi').click()

  })
  
  it('Cari Estimasi Jika Kode Ditemukan', () => {
    cy.visit('\/')
    cy.visit('\/public/agama/islam')
    cy.visit('\/public/agama/islam/haji/estimasi')
    cy.get('#nomor_porsi').type('1301579999')
    cy.get('button').contains('Cari Nomor Porsi').click()
  })

  it('Cari Pembatalan Jika Kode Tidak Ditemukan', () => {
    cy.visit('\/')
    cy.visit('\/public/agama/islam')
    cy.visit('\/public/agama/islam/haji/pembatalan')
    cy.get('#nomor_porsi').type('13015799993')
    cy.get('button').contains('Cari Nomor Porsi').click()
    cy.contains('Cari Nomor Porsi').click()

  })
  
  it('Cari Pembatalan Jika Kode Ditemukan', () => {
    cy.visit('\/')
    cy.visit('\/public/agama/islam')
    cy.visit('\/public/agama/islam/haji/pembatalan')
    cy.get('#nomor_porsi').type('2500015706')
    cy.get('button').contains('Cari Nomor Porsi').click()
  })

  it('Cari Pelunasan Jika Kode Tidak Ditemukan', () => {
    cy.visit('\/')
    cy.visit('\/public/agama/islam')
    cy.visit('\/public/agama/islam/haji/pelunasan')
    cy.get('#nomor_porsi').type('13015799993')
    cy.get('button').contains('Cari Nomor Porsi').click()
    cy.contains('Cari Nomor Porsi').click()

  })
  
  it('Cari Pelunasan Jika Kode Ditemukan', () => {
    cy.visit('\/')
    cy.visit('\/public/agama/islam')
    cy.visit('\/public/agama/islam/haji/pelunasan')
    cy.get('#nomor_porsi').type('1300420980')
    cy.get('button').contains('Cari Nomor Porsi').click()
  })
})