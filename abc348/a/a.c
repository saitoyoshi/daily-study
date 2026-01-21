#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  int n;
  scanf("%d", &n);
  for (int i=1;i<=n;i++) {
	if (i % 3 == 0) {
		putchar('x');
	} else {
		putchar('o');
	}
  }
  putchar('\n');
  return 0;
}
