# ADR 0003: Isolate devices behind adapters

- Status: Accepted
- Date: 2026-12-30

## Context

The platform should be demonstrable without purchasing barriers, cameras, RFID readers, sensors or payment terminals.

## Decision

Define device-facing contracts and provide software simulators for local development and testing. Real hardware integrations can be added through separate adapters without changing parking workflows.

## Consequences

- Simulator traffic uses the same application interfaces as device integrations.
- Timeouts, retries, duplicate events and delayed acknowledgements can be tested.
- No physical hardware is required.
