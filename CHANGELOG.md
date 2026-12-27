## [5.0.2](https://github.com/audunru/model-history/compare/v5.0.1...v5.0.2) (2026-12-27)

### Bug Fixes

* return empty changes as objects in History resource ([#142](https://github.com/audunru/model-history/issues/142)) ([e4a9f15](https://github.com/audunru/model-history/commit/e4a9f156b71626ed64d9593732c192953c690b0f))

## [5.0.1](https://github.com/audunru/model-history/compare/v5.0.0...v5.0.1) (2026-12-27)

### Bug Fixes

* add types to History resource and Change model ([#141](https://github.com/audunru/model-history/issues/141)) ([fb4d9c0](https://github.com/audunru/model-history/commit/fb4d9c0c46f47bb005717e7b24819caf7355e3c1))

# [5.0.0](https://github.com/audunru/model-history/compare/v4.2.0...v5.0.0) (2026-12-22)

* feat!: require PHP 8.4 ([#138](https://github.com/audunru/model-history/issues/138)) ([0986176](https://github.com/audunru/model-history/commit/0986176fd58999301f43b789d9d365606507fa40))

### BREAKING CHANGES

* PHP 8.4 is now the minimum required version.

# [4.2.0](https://github.com/audunru/model-history/compare/v4.1.4...v4.2.0) (2026-11-13)


### Features

* record changes without an authenticated user when enabled ([#126](https://github.com/audunru/model-history/issues/126)) ([11e5735](https://github.com/audunru/model-history/commit/11e57350b80663e31c44dc3347304d0d96c5c94f))

## [4.1.4](https://github.com/audunru/model-history/compare/v4.1.3...v4.1.4) (2026-10-11)


### Bug Fixes

* store the morph alias of the owner in history ([#118](https://github.com/audunru/model-history/issues/118)) ([dd579d3](https://github.com/audunru/model-history/commit/dd579d3022fa2de7ed9845344e9581521d01f197))

## [4.1.3](https://github.com/audunru/model-history/compare/v4.1.2...v4.1.3) (2026-10-11)


### Bug Fixes

* do not record attributes with encrypted casts in history ([#116](https://github.com/audunru/model-history/issues/116)) ([d0a6103](https://github.com/audunru/model-history/commit/d0a6103a3bcc752d2249cc9157bde3ba03047822)), closes [#115](https://github.com/audunru/model-history/issues/115)

## [4.1.2](https://github.com/audunru/model-history/compare/v4.1.1...v4.1.2) (2026-05-30)


### Bug Fixes

* ignore password, remember_token, and api_token in history by default ([#100](https://github.com/audunru/model-history/issues/100)) ([b6c9c67](https://github.com/audunru/model-history/commit/b6c9c674fd2b44685eb441a02c89ff0bcb4014d2))

## [4.1.1](https://github.com/audunru/model-history/compare/v4.1.0...v4.1.1) (2026-05-30)


### Bug Fixes

* log changed attribute names instead of values when no user is authenticated ([#99](https://github.com/audunru/model-history/issues/99)) ([d58155b](https://github.com/audunru/model-history/commit/d58155b4a3c5b3da813bd41508a284e935a9d33c))

# [4.1.0](https://github.com/audunru/model-history/compare/v4.0.0...v4.1.0) (2026-05-25)


### Features

* add Trivy security scan workflow ([#94](https://github.com/audunru/model-history/issues/94)) ([9d20214](https://github.com/audunru/model-history/commit/9d20214306fb8fc54ffa875065185b7aeadc6307))

# [4.0.0](https://github.com/audunru/model-history/compare/v3.0.5...v4.0.0) (2026-03-24)


### Features

* laravel 13 support ([#88](https://github.com/audunru/model-history/issues/88)) ([b247281](https://github.com/audunru/model-history/commit/b24728121e7e1e84903e91eac9cf611ff466cf68))


### BREAKING CHANGES

* Laravel 13 is now the minimum required version, which also means PHP 8.3 is required

## [3.0.5](https://github.com/audunru/model-history/compare/v3.0.4...v3.0.5) (2025-11-15)


### Bug Fixes

* force semantic release ([69d00d8](https://github.com/audunru/model-history/commit/69d00d81ca340a81d8e9b05b324e7be18be5cd22))

# Changelog

## [3.0.3](https://github.com/audunru/model-history/compare/v3.0.2...v3.0.3) (2025-10-02)


### Miscellaneous Chores

* **deps-dev:** bump friendsofphp/php-cs-fixer ([#61](https://github.com/audunru/model-history/issues/61)) ([809f6bd](https://github.com/audunru/model-history/commit/809f6bdffb47bf0159544068cdb2b0bbca6a523d))
* **deps:** bump laravel/framework in the production-dependencies group ([#60](https://github.com/audunru/model-history/issues/60)) ([ad1fe7d](https://github.com/audunru/model-history/commit/ad1fe7dad5a14fb2ccfcef4066867e33bd838022))

## [3.0.2](https://github.com/audunru/model-history/compare/v3.0.1...v3.0.2) (2025-09-16)


### Miscellaneous Chores

* **deps-dev:** bump friendsofphp/php-cs-fixer ([#53](https://github.com/audunru/model-history/issues/53)) ([b3324af](https://github.com/audunru/model-history/commit/b3324af1243cf34ffa6e8f9600696895f142ea22))
* **deps-dev:** bump friendsofphp/php-cs-fixer ([#59](https://github.com/audunru/model-history/issues/59)) ([d4f0602](https://github.com/audunru/model-history/commit/d4f0602f3232c164209e1347e47dd984f121a3df))
* **deps-dev:** bump the development-dependencies group with 3 updates ([#49](https://github.com/audunru/model-history/issues/49)) ([dc3f31a](https://github.com/audunru/model-history/commit/dc3f31a3e52be06a142d1cb548050c4921548e5e))
* **deps-dev:** bump the development-dependencies group with 3 updates ([#55](https://github.com/audunru/model-history/issues/55)) ([efb327b](https://github.com/audunru/model-history/commit/efb327b9f36cfbcd09ac9bf430bb91ab022bb238))
* **deps:** bump actions/checkout from 4 to 5 ([#57](https://github.com/audunru/model-history/issues/57)) ([4ab1bbe](https://github.com/audunru/model-history/commit/4ab1bbe44fdf4ef855d0f34b62295007e9a73a06))
* **deps:** bump amannn/action-semantic-pull-request from 5 to 6 ([#56](https://github.com/audunru/model-history/issues/56)) ([74610ae](https://github.com/audunru/model-history/commit/74610ae227cdba824c415d31c5d0d5a5be4d7c54))
* **deps:** bump laravel/framework in the production-dependencies group ([#50](https://github.com/audunru/model-history/issues/50)) ([694fae7](https://github.com/audunru/model-history/commit/694fae79c75bf47378a1a57915c37e840a8471d2))
* **deps:** bump laravel/framework in the production-dependencies group ([#54](https://github.com/audunru/model-history/issues/54)) ([e85f22d](https://github.com/audunru/model-history/commit/e85f22d1928b9ed45e5913ac6cfc20ffc86b3251))
* **deps:** bump laravel/framework in the production-dependencies group ([#58](https://github.com/audunru/model-history/issues/58)) ([da5dde2](https://github.com/audunru/model-history/commit/da5dde2845f374a0b3b9fadcfda99d3218410488))
* **deps:** bump the production-dependencies group with 2 updates ([#52](https://github.com/audunru/model-history/issues/52)) ([1ad8ce4](https://github.com/audunru/model-history/commit/1ad8ce476e5cec622dfe0edf2ca1f446069c770c))

## [3.0.1](https://github.com/audunru/model-history/compare/v3.0.0...v3.0.1) (2025-06-07)


### Miscellaneous Chores

* **deps-dev:** bump friendsofphp/php-cs-fixer ([#42](https://github.com/audunru/model-history/issues/42)) ([801a3c1](https://github.com/audunru/model-history/commit/801a3c13aa1ebefc93b89aaab18c416e75f7b2be))
* **deps-dev:** bump the development-dependencies group across 1 directory with 3 updates ([#47](https://github.com/audunru/model-history/issues/47)) ([05c371a](https://github.com/audunru/model-history/commit/05c371af91b83416e39eecbfbcf1b3572a1c0d8c))
* **deps:** bump laravel/framework in the production-dependencies group ([#48](https://github.com/audunru/model-history/issues/48)) ([2e3dbcc](https://github.com/audunru/model-history/commit/2e3dbccf4cf033c9665a6bb823514052979a5a6d))
* **deps:** bump league/commonmark in the composer group ([#46](https://github.com/audunru/model-history/issues/46)) ([afdb718](https://github.com/audunru/model-history/commit/afdb71816f150e66675d8c3af85b22c2dda644bc))
* **deps:** bump the production-dependencies group with 2 updates ([#41](https://github.com/audunru/model-history/issues/41)) ([63a4b80](https://github.com/audunru/model-history/commit/63a4b808c887c3bbb96dbc3f3d710083b72c7b18))
* **deps:** bump the production-dependencies group with 2 updates ([#44](https://github.com/audunru/model-history/issues/44)) ([6a60509](https://github.com/audunru/model-history/commit/6a60509df77ae88ce71e8634672f702f98e571a6))

## [3.0.0](https://github.com/audunru/model-history/compare/v2.1.5...v3.0.0) (2025-03-16)


### ⚠ BREAKING CHANGES

* laravel 12 support ([#40](https://github.com/audunru/model-history/issues/40))

### Features

* laravel 12 support ([#40](https://github.com/audunru/model-history/issues/40)) ([65b1669](https://github.com/audunru/model-history/commit/65b1669aeddba710f8223954412e5a5227e12fe4))


### Miscellaneous Chores

* **deps-dev:** bump friendsofphp/php-cs-fixer ([#36](https://github.com/audunru/model-history/issues/36)) ([d941071](https://github.com/audunru/model-history/commit/d941071a2d5c15115a5ba93cd24c1175315e5513))
* **deps-dev:** bump friendsofphp/php-cs-fixer ([#38](https://github.com/audunru/model-history/issues/38)) ([33fd7c7](https://github.com/audunru/model-history/commit/33fd7c72111e5a0000d360b3b6ab3d4ee5920b30))
* rename master branch to main ([1232a43](https://github.com/audunru/model-history/commit/1232a4364f61d7fab0f8124e1cb3b0d4c6b7437f))

## [2.1.5](https://github.com/audunru/model-history/compare/v2.1.4...v2.1.5) (2025-03-07)


### Miscellaneous Chores

* **deps-dev:** bump friendsofphp/php-cs-fixer ([#33](https://github.com/audunru/model-history/issues/33)) ([dd2fab2](https://github.com/audunru/model-history/commit/dd2fab2990e3b5ae3f1dc473f1a4261e138e38cb))
* **deps-dev:** bump friendsofphp/php-cs-fixer ([#34](https://github.com/audunru/model-history/issues/34)) ([f1313b4](https://github.com/audunru/model-history/commit/f1313b42ee46536fee9675f2bceaaf46093ba843))
* **deps-dev:** bump friendsofphp/php-cs-fixer from 3.68.5 to 3.69.0 ([#30](https://github.com/audunru/model-history/issues/30)) ([f2de067](https://github.com/audunru/model-history/commit/f2de0678a91d92d2b6846aefa376670dcb822471))
* **deps-dev:** bump orchestra/testbench from 9.9.0 to 9.10.0 ([#31](https://github.com/audunru/model-history/issues/31)) ([9d1cfdd](https://github.com/audunru/model-history/commit/9d1cfddd59c2f65531d6d954bccb54e354273081))
* **deps:** bump laravel/framework in the composer group ([#35](https://github.com/audunru/model-history/issues/35)) ([bf8bb2e](https://github.com/audunru/model-history/commit/bf8bb2ef0e7a488477ef235b6de1dd919040296a))

## [2.1.4](https://github.com/audunru/model-history/compare/v2.1.3...v2.1.4) (2025-02-14)


### Miscellaneous Chores

* **deps:** bump spatie/laravel-package-tools from 1.18.3 to 1.19.0 ([#27](https://github.com/audunru/model-history/issues/27)) ([7ac22ad](https://github.com/audunru/model-history/commit/7ac22ad72969d4eca18161cd5c8398dfb6269a6a))

## [2.1.3](https://github.com/audunru/model-history/compare/v2.1.2...v2.1.3) (2025-02-01)


### Miscellaneous Chores

* dependabot config ([11bf1fd](https://github.com/audunru/model-history/commit/11bf1fdabd885b958b374a10f2044f08791ac156))
* **deps-dev:** bump fakerphp/faker from 1.23.1 to 1.24.1 ([#23](https://github.com/audunru/model-history/issues/23)) ([f5c62ea](https://github.com/audunru/model-history/commit/f5c62eaed396756c8a5ab26b4f6123a9816f8c9a))
* **deps-dev:** bump orchestra/testbench from 9.2.0 to 9.9.0 ([#24](https://github.com/audunru/model-history/issues/24)) ([41cf268](https://github.com/audunru/model-history/commit/41cf268647fa59bc0ed94f9b7c3b9a91d054dc9e))
* **deps:** bump laravel/framework from 11.31.0 to 11.41.3 ([#26](https://github.com/audunru/model-history/issues/26)) ([d44cc02](https://github.com/audunru/model-history/commit/d44cc02b94877c8cbced6deb673f84f776b03935))

## [2.1.2](https://github.com/audunru/model-history/compare/v2.1.1...v2.1.2) (2024-12-10)


### Miscellaneous Chores

* **deps:** bump laravel/framework ([#19](https://github.com/audunru/model-history/issues/19)) ([2c2a8d4](https://github.com/audunru/model-history/commit/2c2a8d49e29dad02d44c20a4f245467d5a5722d1))
* **deps:** bump league/commonmark ([#21](https://github.com/audunru/model-history/issues/21)) ([588a759](https://github.com/audunru/model-history/commit/588a759818eb844472911c8a2ab953639117fa1b))

## [2.1.1](https://github.com/audunru/model-history/compare/v2.1.0...v2.1.1) (2024-11-06)


### Miscellaneous Chores

* **deps:** bump the composer group across 1 directory with 2 updates ([#17](https://github.com/audunru/model-history/issues/17)) ([e1d4295](https://github.com/audunru/model-history/commit/e1d4295a281cb1ef12d6fab9f29ded063bd73275))

## [2.1.0](https://github.com/audunru/model-history/compare/v2.0.2...v2.1.0) (2024-07-16)


### Features

* stronger phpdoc typehints ([#15](https://github.com/audunru/model-history/issues/15)) ([63107c3](https://github.com/audunru/model-history/commit/63107c3e1af475c9a58b5b715e08fc1389c7d8dc))


### Miscellaneous Chores

* update dependencies ([7007309](https://github.com/audunru/model-history/commit/700730980a52f3d7fe8566dc3e9d3157adc09cf3))

## [2.0.2](https://github.com/audunru/model-history/compare/v2.0.1...v2.0.2) (2024-05-20)


### Miscellaneous Chores

* parallel php-cs-fixer ([bda77ae](https://github.com/audunru/model-history/commit/bda77ae6754bcfb6550c381b80ea2750f0001477))
* update dependencies ([d3fe461](https://github.com/audunru/model-history/commit/d3fe461c2c504bc00cf82d5eb486bc50c74751ec))

## [2.0.1](https://github.com/audunru/model-history/compare/v2.0.0...v2.0.1) (2024-05-05)


### Bug Fixes

* history can be returned from API even if change owner is deleted ([#11](https://github.com/audunru/model-history/issues/11)) ([8f1332d](https://github.com/audunru/model-history/commit/8f1332dfc1ee38f378aa095a39035023c42660fe))

## [2.0.0](https://github.com/audunru/model-history/compare/v1.0.1...v2.0.0) (2024-04-07)


### Features

* laravel 11 support ([#8](https://github.com/audunru/model-history/issues/8)) ([b5760e9](https://github.com/audunru/model-history/commit/b5760e9600518de056336596cd7d70598095ea47))


### Miscellaneous Chores

* release 2.0.0 ([c4b7b27](https://github.com/audunru/model-history/commit/c4b7b27bacb5606830543b1d7534d9526ed16aaa))

## [1.0.1](https://github.com/audunru/model-history/compare/v1.0.0...v1.0.1) (2024-04-07)


### Miscellaneous Chores

* delete prettier config ([dacb6f9](https://github.com/audunru/model-history/commit/dacb6f963fdfae153738bea17678d9621632ea17))
* update dependencies ([b81cbcb](https://github.com/audunru/model-history/commit/b81cbcb00dfe28322edcb38f3d941b30b5346cda))
* update phpunit ([653c6dc](https://github.com/audunru/model-history/commit/653c6dc82a0b2b02c7e79f1a8ffc65aac1a8449a))
* update styleci config ([70be1e8](https://github.com/audunru/model-history/commit/70be1e8643b4a2e7c1e0793379454f648858088e))
