# Changelog

todo: for actor type validate the structure of publicKey

todo: NodeInfo to grab from remote or if you use this framework as server you can respond nodeinfo

todo: ontology matrix, make it configurable wich ontology is used by which distant server
you have to check which standard(ontology) an incoming request is. And also, which standard the distant server speaks
Also which signature type the distant servers speaks

## v0.12.0 2026-11-30

Internal Type-Structure changed.

* replace abstraction with trait and interfaces so the nested objects are not nested anymore
* Testing ALL Examples from https://www.w3.org/TR/activitystreams-vocabulary/ to ensure that really everything works
* 4 Properties now implemented(against dirty vars)

## v0.11.0 2026-11-27

Replace symfony/http-foundation with Guzzle guzzlehttp/guzzle
Refactoring PHPUnit Tests

## v0.10.0 2026-11-26

* First Pattern to test filefabrik/rfc9421 Message Signing Workflow with the old existing Landrok
* with corrected username
