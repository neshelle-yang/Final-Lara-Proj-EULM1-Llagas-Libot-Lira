# Member 2 commit steps

Put this 'books' folder NEXT TO the repo folder (not inside it). Run these inside the repo, on dev-member2-Libot.

## 01
```
git apply ../books/01.patch
git add -A
git commit -m "feat: add categories table and Category model"
```

## 02
```
git apply ../books/02.patch
git add -A
git commit -m "feat: seed book categories"
```

## 03
```
git apply ../books/03.patch
git add -A
git commit -m "feat: add books table migration based on ERD"
```

## 04
```
git apply ../books/04.patch
git add -A
git commit -m "feat: add Book model with category relationship"
```

## 05
```
git apply ../books/05.patch
git add -A
git commit -m "feat: seed 15 sample books"
```

## 06
```
git apply ../books/06.patch
git add -A
git commit -m "feat: add Books list page with pagination and nav link"
```

## 07
```
git apply ../books/07.patch
git add -A
git commit -m "feat: add create book form with server-side validation"
```

## 08
```
git apply ../books/08.patch
git add -A
git commit -m "feat: add book details page"
```

## 09
```
git apply ../books/09.patch
git add -A
git commit -m "feat: add edit and update for books"
```

## 10
```
git apply ../books/10.patch
git add -A
git commit -m "feat: add admin-only delete with confirmation modal"
```

## 11
```
git apply ../books/11.patch
git add -A
git commit -m "feat: add book search by title, author, or ISBN"
```

## 12
```
git apply ../books/12.patch
git add -A
git commit -m "feat: add live search with JavaScript"
```

## Push
```
git push origin dev-member2-Libot
```
