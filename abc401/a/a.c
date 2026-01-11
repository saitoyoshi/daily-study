#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  int n;
  scanf("%d", &n);
  if (200 <= n && n <= 299) {
	puts("Success");
  } else {
	puts("Failure");
  }
  return 0;
}
