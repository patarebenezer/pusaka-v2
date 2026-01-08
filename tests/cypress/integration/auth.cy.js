describe('Autentikasi', () => {
  it('Feedback error ketika gagal login', () => {
    cy.visit('\/login')

    cy.get('#email').type('test@gmail.com')
    cy.get('#password').type('000000')
    cy.get('form').submit()
    
    cy.contains('These credentials do not match our records.')
  })

  it('Login Admin', () => {
    cy.visit('\/login')

    cy.get('#email').type('admin@gmail.com')
    cy.get('#password').type('000000')
    cy.get('form').submit()

  })

  it('Logout', () => {
    cy.get('.siderbar-link').first().click({force: true})
    cy.get('#form_logout').submit()
  })

})