describe('search', () => {


    it('test search dan download ', () => {
      cy.visit('\/login');
  
      cy.get('#email').type('direkturA@gmail.com');
      cy.get('#password').type('password');
      cy.get('form').submit();
      cy.get('#nav-pesantren-tab > .p-2').click();
      cy.get('#pesantren_filter > label > input').type('Aceh');
      cy.get('#pesantren_wrapper > .dt-buttons > .dt-button').click();
  
    //   cy.visit('\/direktorat/profile')
  
    //   cy.get('#newPassword').type('000000');
    //   cy.get('#password').type('000000');
    })
 
  
  
  
  
    
  
  
  })
  
  
  
  