# 10. GitHub Guide

The exam asks for a repository with the custom code, a README, documentation, **at least 8 meaningful commits** and **one feature branch merged by pull request**. Make the commits for real, as you do the work. Never fake them.

## Set up
```
cd Apex_Farm_Full_Project
git init
git branch -M main
```
Create an empty repository on github.com (no README), then:
```
git remote add origin https://github.com/YOUR-USERNAME/apex-farm-website.git
```
The included `.gitignore` already excludes `wp-config.php`, uploads, backups and SQL dumps with data. **Never push passwords or database credentials.**

## Suggested commit plan (one commit per real piece of work)
1. `Add project README and folder structure`
2. `Add child theme with header, footer and base styles`
3. `Add home page template and farm photographs`
4. `Add plugin database tables and CRUD helpers`
5. `Add admin screens for items, categories and enquiries`
6. `Add catalogue shortcode with search and filter`
7. `Add enquiry form with validation, nonce and rate limit`
8. `Add security hardening module`
9. `Add SEO module: meta, schema, robots`
10. `Add documentation pack and deployment guide`

Command for each:
```
git add .
git commit -m "Add child theme with header, footer and base styles"
git push -u origin main
```

## Feature branch and pull request
```
git checkout -b feature/enquiry-form
# do the work, then
git add .
git commit -m "Add enquiry form with validation, nonce and rate limit"
git push -u origin feature/enquiry-form
```
On GitHub click **Compare and pull request**, describe the change, then **Merge pull request**. Back on your computer:
```
git checkout main
git pull
```
Take a dated screenshot of the merged pull request and of the commit history.

## Share
Make the repository public or add your examiner as a collaborator, and put the link on the cover page.
