# Documentation

Here are the links to the documentation for versions that are still supported : 

- [PHP CompatInfo DB 5.14](https://llaville.github.io/php-compatinfo-db/5.14/)
- [PHP CompatInfo DB 6.31](https://llaville.github.io/php-compatinfo-db/6.31/)
- [PHP CompatInfo DB 6.32](https://llaville.github.io/php-compatinfo-db/6.32/)
- [PHP CompatInfo DB 6.33](https://llaville.github.io/php-compatinfo-db/6.33/)
- [PHP CompatInfo DB 6.34](https://llaville.github.io/php-compatinfo-db/6.34/)
- [PHP CompatInfo DB 6.35](https://llaville.github.io/php-compatinfo-db/6.35/)

Full documentation may be found in `docs` folder into this repository, and may be read online without to do anything else.

As alternative, you may generate a professional static site with [Material for MkDocs][mkdocs-material].

Configuration file `mkdocs.yml` is available and if you have Docker support, 
the documentation site can be simply build with following command:

```shell
docker run --rm -it -u "$(id -u):$(id -g)" -v ${PWD}:/docs squidfunk/mkdocs-material build --verbose
```

[mkdocs-material]: https://github.com/squidfunk/mkdocs-material
