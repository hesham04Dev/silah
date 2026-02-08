Week 1: The Skeleton (Database & Logic)

Goal: Get the environment running and the data structured.

   [x] Day 1: Foundation. Install Laravel, install Filament PHP,  Ensure you can log in to the /admin panel.

    Day 2: Schema Day. Create the Migrations for Departments, Suggestions, and Reports. Run php artisan migrate.

    Day 3: Filament Resources. Use php artisan make:filament-resource to automatically generate the CRUD (Create, Read, Update, Delete) interfaces for your tables.

    Day 4: User Roles. Set up a simple "Is_Admin" boolean on the User model. Ensure only Admins can see the "Reports" list, while Employees can only see a submission form.

    Day 5: The Suggestion Box. Build the "Enhancement Request" form. Add a "Vote" button (using a Filament Action) so employees can support each other's ideas.

    Day 6: Anonymous Reporting. Build the "Problem Report" form. Add a toggle for "Remain Anonymous." Logic check: If toggled, the UI must hide the user_id from the Admin.

    Day 7: Review & Rest. Test the flow. Can an employee submit? Can an admin see it? Fix any obvious bugs.

Week 2: The Experience (UI & Interaction)

Goal: Make it look like a real product and add communication.

    Day 8: Custom Dashboards. Use Filament "Widgets" to create a stats bar for the Admin (e.g., "5 New Problems Reported," "12 Suggestions Pending").

    Day 9: The Status Workflow. Add a "Status" dropdown to Suggestions (New → Under Review → Approved → Implemented).

    Day 10: Communication Loop. Enable "Comments" or "Notes" on each report. When an Admin types a note, the Employee should be able to see it on their dashboard.

    Day 11: Branding. Use Tailwind to change the primary colors to your brand. Add your logo to the Filament top bar.

    Day 12: Simple Notifications. Set up Laravel's built-in Database Notifications. When an Admin updates a status, the Employee sees a "Bell" icon notification.

    Day 13: Deployment. Move the code to your Rocky/Fedora server using Docker. Set up the reverse proxy (Nginx) so you can access it via a domain.

    Day 14: The "Sell" Demo. Create a dummy company with 5 fake employees and 10 fake suggestions to show potential buyers how the data looks when "full."









 
    - [ ] scdual probrem reporting
    - [ ] add work rules with suggestions


    - [x] be able to create employees and change password
    - [x] the user able to create a report (only see his reports,admin see all)
    - [x] the user able to create a suggestion (can see other report but cant edit them)
    - [-] add kanban borads
        - [ ] add comment button in the kanboard or something (custom shape)
        - [ ] hide the kanboard pages and put them inside the resources if possible
        - [ ] hide the completed and rejected and if possible to change the stile to make it a mini by making the complete box at top and reject at bottom (but the question how to un reject or un complete a completed)
        - [ ] report kanboard not working idk??
    - [x] alow admin to edit the status only
    - [x] add likes to thore suggestion and order by the most liked one
    - [x] allow other to view in full screen
        - [ ] make  customaization for the view
    - [ ] add langs to it 
    - [ ] use a text editor rather than normal textarea
    - [x] prevent other from delete suggestion only admin can do 
    - [x] prevent edit from admin for the problems
    - [ ] add comment section for the report from admin and from employee
    - [ ] add comment section for the suggestion
    - [ ] add comment section for the perk
    - [ ] add comment section for the rules
    - [ ] What how i can edit somthing that i dont have a policy to it !! (in kanboard)





2026/2/1

    -------------------
- [-] add rules 
- [ ] create a way to link the suggestion with rules if user suggest rule edit or new rule
- [x] fix report kanboard
- [x] hide kanboard fron non admins
- [x] make prek able to add and edit by the creator only

- [x] hide disapled perks only can view it for admin and creator


- [x] add comments foreach resource
- [ ] add email messages for status changes
- [ ] see how to encript the project not nessary
- [ ] see how to encript the id in reports (some nessary)
- [ ] add btns to table 
- [ ] create another view rather than table
- [x] very important edit (add logs for every thing how idk)
- [ ] change the name of report from report to Problem or request or idk


- [x] add enps and related ..... in home emp
- [ ] serch for a way for icon only menu
- [x] build dashboard for admin and others but for emp show the enps and others (may also for the admin)

- [ ] re arrange the widget in the dashboard
- [ ] replace the enps with stat with inline chart
- [ ] improve the shape of the happines metric


- [ ] add monthly chart for the suggestion
- [ ] also for the reports


-------------

- [x] see the infolists and see how to comments not in tables
- [ ] add cards view and table view
- [ ] see what to do with the kanban board (to limit the cards)

- [ ] do a full test
- [ ] improve the security (move the user id , is enabled ... to before insert)
- [x] add arabic to it
- [ ] add type to suggestion
- [ ] add condition for the reports (all new reports appears in the next day to the admin)
- [ ] add link to rule in suggestion in code 


    