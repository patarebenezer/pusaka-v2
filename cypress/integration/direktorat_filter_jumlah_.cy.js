describe('filter jumlah', () => {


    it('test filter dan select ', () => {
      cy.visit('\/login');
  
      cy.get('#email').type('direkturA@gmail.com');
      cy.get('#password').type('password');
      cy.get('form').submit();
      cy.get('#nav-Pesantren-tab > .p-2').click();
      cy.get('#jumlahSantriPesantren > :nth-child(1) > :nth-child(1) > .font-size12').type('100');
      cy.get('#jumlahSantriPesantren > :nth-child(1) > :nth-child(2) > .font-size12').type('1000');

    //   cy.visit('\/direktorat/profile')
  
    //   cy.get('#newPassword').type('000000');
    //   cy.get('#password').type('000000');
    })
 
  
  
  
  
    
  
  
  })
  
  
  
  