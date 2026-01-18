#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
//   a b d
  int a,b,d;
  scanf("%d %d %d", &a, &b, &d);
  for (int i = a; i != b; i += d) {
	printf("%d ",i);
  }
  printf("%d\n", b);
  return 0;
}
