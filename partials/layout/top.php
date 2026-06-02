<!DOCTYPE html>

<html <?php language_attributes(); ?><?php if( function_exists( 'bp_color_mode_html_attributes' ) ) echo bp_color_mode_html_attributes(); ?>>

<?php get_template_part( 'partials/layout/head' ); ?>

<body <?php body_class( BP_ADD_BODY_CLASS ); ?>>

<?php if( BP_NAVBAR_ENABLED ): ?>

    <?php get_template_part( 'partials/layout/navbar' ); ?>

<?php endif; ?>

<div class="bp_global_wrap">

<?php do_action( 'bp_global_wrap_prepend' ); ?>

<?php get_header(); ?>

<div class="bp_cols_wrap">

<?php do_action( 'bp_cols_wrap_prepend' ); ?>

<div class="bp_page">

<?php do_action( 'bp_page_prepend' ); ?>

<main class="bp_content">

<?php do_action( 'bp_main_prepend' ); ?>

<div class="the_content">

<?php do_action( 'the_content_prepend' ); ?>
