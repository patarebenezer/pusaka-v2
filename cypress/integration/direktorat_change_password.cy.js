describe('direktorat validasi change password', () => {


  it('jika password lama tidak sesuai ', () => {
    cy.visit('\/login');

    cy.get('#email').type('direkturA@gmail.com');
    cy.get('#password').type('password');
    cy.get('form').submit();

    cy.visit('\/direktorat/profile')

    cy.get('#oldPassword').type('00');
    cy.get('#newPassword').type('000000');
    cy.get('#password').type('000000');
    cy.get('.btn-warning').click();
  })
  it('jika password yang lama sama dengan password yang baru ', () => {
    cy.visit('\/login');

    cy.get('#email').type('direkturA@gmail.com');
    cy.get('#password').type('password');
    cy.get('form').submit();

    cy.visit('\/direktorat/profile')

    cy.get('#oldPassword').type('000000');
    cy.get('#newPassword').type('000000');
    cy.get('#password').type('000000');
    cy.get('.btn-warning').click();
  })



  


})



